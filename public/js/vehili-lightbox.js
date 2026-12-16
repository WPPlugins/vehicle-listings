(function () {
  'use strict';

  var overlay = null;

  function close() {
    if (overlay) {
      overlay.remove();
      overlay = null;
      document.body.classList.remove('vehili-lightbox-open');
    }
  }

  function open(src, alt) {
    close();

    overlay = document.createElement('div');
    overlay.className = 'vehili-lightbox';
    overlay.setAttribute('role', 'dialog');
    overlay.setAttribute('aria-modal', 'true');

    var image = document.createElement('img');
    image.src = src;
    image.alt = alt || '';

    var button = document.createElement('button');
    button.type = 'button';
    button.className = 'vehili-lightbox-close';
    button.setAttribute('aria-label', 'Fermer');
    button.innerHTML = '&times;';

    overlay.appendChild(image);
    overlay.appendChild(button);
    document.body.appendChild(overlay);
    document.body.classList.add('vehili-lightbox-open');

    overlay.addEventListener('click', function (event) {
      if (event.target === overlay || event.target === button) {
        close();
      }
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.addEventListener('click', function (event) {
      var link = event.target.closest('a[data-pswp-src]');

      if (!link) {
        return;
      }

      event.preventDefault();
      open(link.getAttribute('data-pswp-src'), link.querySelector('img') ? link.querySelector('img').alt : '');
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        close();
      }
    });
  });
})();
