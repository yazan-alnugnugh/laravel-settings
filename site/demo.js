const form = document.querySelector('#settings-form');
const scope = document.querySelector('#settings-scope');
const group = document.querySelector('#settings-group');
const key = document.querySelector('#settings-key');
const value = document.querySelector('#settings-value');
const result = document.querySelector('#settings-result');
const rows = document.querySelector('#settings-rows');
const code = document.querySelector('#settings-code');

const scopes = new Map([
    ['app', new Map([['appearance', new Map([['theme', 'light'], ['density', 'comfortable']])]])],
    ['alex', new Map([['appearance', new Map([['theme', 'light']])]])],
    ['sam', new Map([['appearance', new Map([['theme', 'contrast']])]])],
]);

function quote(text) {
    const escaped = String(text).replaceAll('\\', '\\\\').replaceAll("'", "\\'");
    return "'" + escaped + "'";
}

function call(action, ...args) {
    const method = {
        app: { save: 'set', clean: 'clean', clear: 'clear', read: 'group' },
        model: { save: 'setSetting', clean: 'cleanSetting', clear: 'clearSetting', read: 'settingGroup' },
    };
    const global = scope.value === 'app';
    const subject = global ? 'Setting::' : '$user->';
    return subject + method[global ? 'app' : 'model'][action] + '(' + args.map(quote).join(', ') + ');';
}

function render(actionLine = '') {
    const current = scopes.get(scope.value).get(group.value.trim()) || new Map();
    rows.replaceChildren();
    for (const [name, setting] of current) {
        const row = rows.insertRow();
        row.insertCell().textContent = name;
        row.insertCell().textContent = setting === null ? 'null' : JSON.stringify(setting);
    }
    if (!current.size) {
        const cell = rows.insertRow().insertCell();
        cell.colSpan = 2;
        cell.textContent = 'No settings in this group.';
    }

    code.textContent = [actionLine, call('read', group.value.trim())].filter(Boolean).join('\n');
}

function change(action) {
    if (!form.reportValidity()) return;
    const groups = scopes.get(scope.value);
    const groupName = group.value.trim();
    const setting = key.value.trim();
    if (!groupName || !setting) {
        result.textContent = 'Enter a group and a key.';
        return;
    }
    const entries = groups.get(groupName) || new Map();

    if (action === 'save') {
        entries.set(setting, value.value);
        groups.set(groupName, entries);
        result.textContent = 'Saved ' + setting + '.';
        render(call('save', setting, value.value, groupName));
        return;
    }

    if (!entries.has(setting)) {
        result.textContent = 'This group has no key named ' + setting + '.';
        return;
    }
    if (action === 'clear') entries.delete(setting);
    else entries.set(setting, null);
    result.textContent = action === 'clear' ? 'Deleted ' + setting + '.' : 'Set ' + setting + ' to null.';
    render(call(action, setting, groupName));
}

form.addEventListener('submit', event => { event.preventDefault(); change('save'); });
document.querySelector('#settings-clean').addEventListener('click', () => change('clean'));
document.querySelector('#settings-clear').addEventListener('click', () => change('clear'));
for (const [control, event] of [[scope, 'change'], [group, 'input']]) {
    control.addEventListener(event, () => { result.textContent = ''; render(); });
}
render();
