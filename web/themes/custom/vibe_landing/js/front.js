(function (Drupal, once) {
  Drupal.behaviors.vibeLandingForm = {
    attach(context) {
      once('vibeLandingForm', '.js-vibe-contact-form', context).forEach((form) => {
        form.addEventListener('submit', (event) => {
          event.preventDefault();

          const message = form.dataset.successMessage || 'Your request has been sent.';
          const output = form.querySelector('.js-vibe-contact-message');

          form.reset();

          if (output) {
            output.textContent = message;
            output.hidden = false;
          }
        });
      });
    },
  };
})(Drupal, once);
