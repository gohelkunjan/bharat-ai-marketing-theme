(function() {
    var btn = document.getElementById('bharat-scroll-top');
    if (!btn) return;
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) {
            btn.classList.add('visible');
        } else {
            btn.classList.remove('visible');
        }
    }, { passive: true });
    
    btn.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
})();

/* 1-Click Copy Prompt Button */
document.addEventListener('click', function(e) {
    var copyBtn = e.target.closest('.bharat-copy-prompt-btn');
    if (!copyBtn) return;
    var card = copyBtn.closest('.wp-block-column') || copyBtn.parentElement;
    var codeEl = card ? card.querySelector('.bharat-prompt-code') : null;
    if (!codeEl) return;
    var text = codeEl.textContent.trim();
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text).then(function() {
            var orig = copyBtn.getAttribute('data-label') || copyBtn.textContent;
            copyBtn.setAttribute('data-label', orig);
            copyBtn.textContent = '✓ Copied!';
            copyBtn.classList.add('is-copied');
            setTimeout(function() {
                copyBtn.textContent = orig;
                copyBtn.classList.remove('is-copied');
            }, 1800);
        });
    }
});
