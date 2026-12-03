(function () {
    var marketProfiles = document.querySelector('.market-profiles');
    if (!marketProfiles) return;
    var marketHeader = document.querySelector('.header-top');

    function openProfile(hash) {
        if (!hash || hash.length < 2) return;
        var target = document.getElementById(decodeURIComponent(hash.slice(1)));
        if (!target || !marketProfiles.contains(target)) return;
        for (var details = target.closest('details'); details; details = details.parentElement ? details.parentElement.closest('details') : null) {
            details.open = true;
        }
    }

    function updateOffset() {
        var h = marketHeader ? marketHeader.offsetHeight : 0;
        marketProfiles.style.setProperty('--market-header-offset', (h + 16) + 'px');
    }
    updateOffset();
    if (marketHeader && 'ResizeObserver' in window) {
        new ResizeObserver(updateOffset).observe(marketHeader);
    } else {
        window.addEventListener('resize', updateOffset);
    }

    marketProfiles.addEventListener('click', function (event) {
        var link = event.target.closest('a[data-market-jump], a[href^="#market-profile-"]');
        if (!link || !link.hash) return;
        var target = document.getElementById(link.hash.slice(1));
        if (!target) return;
        event.preventDefault();
        openProfile(link.hash);
        if (history.pushState) history.pushState(null, '', link.hash);
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    function fromLocation() {
        if (!location.hash) return;
        openProfile(location.hash);
        var target = document.getElementById(location.hash.slice(1));
        if (target && marketProfiles.contains(target)) {
            requestAnimationFrame(function () { target.scrollIntoView({ block: 'start' }); });
        }
    }
    fromLocation();
    window.addEventListener('hashchange', fromLocation);
})();
