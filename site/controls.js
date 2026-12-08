function addCopyButton(target, button) {
    button.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(target.textContent.trim());
            button.textContent = 'Copied';
        } catch {
            const selection = window.getSelection();
            if (selection) {
                const range = document.createRange();
                range.selectNodeContents(target);
                selection.removeAllRanges();
                selection.addRange(range);
            }
            button.textContent = 'Selected';
        }
        setTimeout(() => { button.textContent = 'Copy'; }, 1400);
    });
}

const install = document.querySelector('.hero-install');
addCopyButton(install.querySelector('code'), install.querySelector('button'));

document.querySelectorAll('.snippet').forEach(snippet => {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'copy';
    button.textContent = 'Copy';
    button.setAttribute('aria-label', 'Copy ' + snippet.querySelector('span').textContent);
    snippet.append(button);
    addCopyButton(snippet.querySelector('code'), button);
});
