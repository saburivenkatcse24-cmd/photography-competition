$(function () {
  const $caption = $('#caption');
  const $count = $('#captionCount');
  const $file = $('#photo');
  const $preview = $('#photoPreview');

  function updateCaptionCount() {
    if ($caption.length) $count.text($caption.val().length);
  }
  updateCaptionCount();
  $caption.on('input', updateCaptionCount);

  $file.on('change', function () {
    const selected = this.files && this.files[0];
    if (!selected) {
      $preview.addClass('d-none');
      return;
    }
    $('#previewName').text(selected.name);
    if (selected.type.startsWith('image/')) {
      const reader = new FileReader();
      reader.onload = event => $('#previewImage').attr('src', event.target.result);
      reader.readAsDataURL(selected);
      $preview.removeClass('d-none').hide().fadeIn(220);
    }
  });

  $('#entryForm').on('submit', function (event) {
    const form = this;
    const checkedGenres = $('input[name="genres[]"]:checked').length;
    let message = '';
    if (!form.checkValidity()) {
      message = 'Please complete the required fields and check your photo details.';
    } else if (!checkedGenres) {
      // Extra tags are optional; leave category to carry the entry type.
      message = '';
    }
    if (message) {
      event.preventDefault();
      form.classList.add('was-validated');
      $('html, body').animate({ scrollTop: $('#entry-form').offset().top - 24 }, 250);
    }
  });

  $('.gallery-card').each(function (index) {
    $(this).delay(index * 45).animate({ opacity: 1 }, 180);
  });
});
