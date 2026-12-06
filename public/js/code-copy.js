document.querySelectorAll('.docs-content pre > code, .page-compare pre > code').forEach(code => {
    const pre = code.parentElement;
    const example = document.createElement('div');
    example.className = 'docs-code-example';

    const copy = document.createElement('button');
    copy.type = 'button';
    copy.className = 'docs-code-copy';
    copy.setAttribute('aria-label', 'Copy code');
    copy.title = 'Copy code';
    copy.innerHTML = `
        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <rect x="7" y="7" width="12" height="12" rx="2"/>
            <path d="M4 13H3a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v1"/>
        </svg>`;

    const feedback = document.createElement('span');
    feedback.className = 'docs-code-copy-feedback';
    feedback.setAttribute('role', 'status');

    let feedbackTimeout;
    copy.addEventListener('click', async () => {
        clearTimeout(feedbackTimeout);
        feedback.textContent = '';

        try {
            await navigator.clipboard.writeText(code.textContent);
            feedback.textContent = 'Copied';
        } catch {
            const range = document.createRange();
            range.selectNodeContents(code);
            const selection = window.getSelection();
            selection.removeAllRanges();
            selection.addRange(range);
            feedback.textContent = 'Code selected. Copy it manually.';
        }

        feedbackTimeout = setTimeout(() => {
            feedback.textContent = '';
        }, 3000);
    });

    pre.replaceWith(example);
    example.append(pre, copy, feedback);
});
