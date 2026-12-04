document.addEventListener('DOMContentLoaded', () => {
    const galleryElement = document.querySelector('.my-gallery');
    if (!galleryElement) return;

    // build items array
    const items = Array.from(galleryElement.querySelectorAll('figure')).map(el => {
        const a = el.querySelector('a');
        const size = a.getAttribute('data-size').split('x');
        return {
            src: a.getAttribute('href'),
            w: parseInt(size[0], 10),
            h: parseInt(size[1], 10),
            title: el.querySelector('figcaption').textContent,
            msrc: a.querySelector('img').getAttribute('src') // for low-res placeholder
        };
    });

    // define options (if needed)
    const options = {
        index: 0, // start at first slide
    };

    // Initializes and opens PhotoSwipe
    const gallery = new PhotoSwipe(document.querySelectorAll('.pswp')[0], PhotoSwipeUI_Default, items, options);
    gallery.init();
});
