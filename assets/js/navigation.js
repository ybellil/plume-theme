/**
 * Plume - Navigation + Back to top + Slideshow
 */

( function() {
    // =====================
    // Mobile menu toggle
    // =====================
    var toggle = document.getElementById( 'plume-menu-toggle' );
    var nav = document.getElementById( 'plume-nav' );

    if ( toggle && nav ) {
        toggle.addEventListener( 'click', function() {
            nav.classList.toggle( 'active' );
            var expanded = toggle.getAttribute( 'aria-expanded' ) === 'true';
            toggle.setAttribute( 'aria-expanded', ! expanded );
        } );

        document.addEventListener( 'click', function( e ) {
            if ( ! nav.contains( e.target ) && ! toggle.contains( e.target ) ) {
                nav.classList.remove( 'active' );
                toggle.setAttribute( 'aria-expanded', 'false' );
            }
        } );
    }

    // =====================
    // Header shadow on scroll
    // =====================
    var header = document.getElementById( 'plume-header' );
    if ( header ) {
        window.addEventListener( 'scroll', function() {
            header.classList.toggle( 'scrolled', window.scrollY > 10 );
        } );
    }

    // =====================
    // Search toggle
    // =====================
    var searchToggle = document.getElementById( 'plume-search-toggle' );
    var searchBar = document.getElementById( 'plume-search-bar' );
    if ( searchToggle && searchBar ) {
        searchToggle.addEventListener( 'click', function() {
            searchBar.classList.toggle( 'active' );
            if ( searchBar.classList.contains( 'active' ) ) {
                var input = searchBar.querySelector( 'input[type="search"]' );
                if ( input ) input.focus();
            }
        } );
    }

    // =====================
    // Back to top
    // =====================
    var backBtn = document.getElementById( 'plume-back-to-top' );
    if ( backBtn ) {
        window.addEventListener( 'scroll', function() {
            backBtn.classList.toggle( 'visible', window.scrollY > 300 );
        } );
        backBtn.addEventListener( 'click', function() {
            window.scrollTo( { top: 0, behavior: 'smooth' } );
        } );
    }

    // =====================
    // Slideshow
    // =====================
    var slideshow = document.querySelector( '.plume-slideshow' );
    if ( ! slideshow ) return;

    var slides = slideshow.querySelectorAll( '.plume-slide' );
    var dots = slideshow.querySelectorAll( '.plume-slide-dot' );
    var thumbs = slideshow.querySelectorAll( '.plume-slide-thumb' );
    var prevBtn = slideshow.querySelector( '.plume-slide-prev' );
    var nextBtn = slideshow.querySelector( '.plume-slide-next' );
    var progressBar = slideshow.querySelector( '.plume-slide-progress-bar' );

    if ( slides.length < 2 ) return;

    var current = 0;
    var total = slides.length;
    var autoplay = slideshow.dataset.autoplay === 'true';
    var speed = parseInt( slideshow.dataset.speed ) || 5000;
    var timer = null;
    var paused = false;

    function goTo( index ) {
        slides[ current ].classList.remove( 'active' );
        if ( dots[ current ] ) dots[ current ].classList.remove( 'active' );
        if ( thumbs[ current ] ) thumbs[ current ].classList.remove( 'active' );

        current = ( index + total ) % total;

        slides[ current ].classList.add( 'active' );
        if ( dots[ current ] ) dots[ current ].classList.add( 'active' );
        if ( thumbs[ current ] ) thumbs[ current ].classList.add( 'active' );

        if ( progressBar && autoplay ) {
            progressBar.style.transition = 'none';
            progressBar.style.width = '0%';
            // Force reflow
            void progressBar.offsetWidth;
            progressBar.style.transition = 'width ' + speed + 'ms linear';
            progressBar.style.width = '100%';
        }
    }

    function next() { goTo( current + 1 ); }
    function prev() { goTo( current - 1 ); }

    function startAutoplay() {
        if ( ! autoplay ) return;
        stopAutoplay();
        timer = setInterval( next, speed );
        if ( progressBar ) {
            progressBar.style.transition = 'width ' + speed + 'ms linear';
            progressBar.style.width = '100%';
        }
    }

    function stopAutoplay() {
        if ( timer ) clearInterval( timer );
        timer = null;
    }

    // Controls
    if ( prevBtn ) prevBtn.addEventListener( 'click', function() { prev(); startAutoplay(); } );
    if ( nextBtn ) nextBtn.addEventListener( 'click', function() { next(); startAutoplay(); } );

    dots.forEach( function( dot ) {
        dot.addEventListener( 'click', function() {
            goTo( parseInt( this.dataset.index ) );
            startAutoplay();
        } );
    } );

    thumbs.forEach( function( thumb ) {
        thumb.addEventListener( 'click', function() {
            goTo( parseInt( this.dataset.index ) );
            startAutoplay();
        } );
    } );

    // Pause on hover
    slideshow.addEventListener( 'mouseenter', function() {
        paused = true;
        stopAutoplay();
        if ( progressBar ) progressBar.style.animationPlayState = 'paused';
    } );

    slideshow.addEventListener( 'mouseleave', function() {
        paused = false;
        startAutoplay();
    } );

    // Touch/swipe support
    var touchStartX = 0;
    var touchEndX = 0;

    slideshow.addEventListener( 'touchstart', function( e ) {
        touchStartX = e.changedTouches[0].screenX;
    }, { passive: true } );

    slideshow.addEventListener( 'touchend', function( e ) {
        touchEndX = e.changedTouches[0].screenX;
        var diff = touchStartX - touchEndX;
        if ( Math.abs( diff ) > 50 ) {
            if ( diff > 0 ) next(); else prev();
            startAutoplay();
        }
    }, { passive: true } );

    // Keyboard
    document.addEventListener( 'keydown', function( e ) {
        if ( e.key === 'ArrowLeft' ) { prev(); startAutoplay(); }
        if ( e.key === 'ArrowRight' ) { next(); startAutoplay(); }
    } );

    // Init
    startAutoplay();
} )();
