// Vanilla JavaScript: custom validation, pass printing and error navigation.
document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('registration-form');
  if (form) {
    const texts = form.querySelectorAll('input:not([type=email]):not([type=checkbox])');
    function validateText(input) {
      input.setCustomValidity(input.required && input.value && !input.value.trim()
        ? 'Enter a value that is not only spaces.' : '');
    }
    texts.forEach(function (input) {
      input.addEventListener('input', function () { validateText(input); });
    });
    form.addEventListener('submit', function (event) {
      texts.forEach(validateText);
      if (!form.checkValidity()) {
        event.preventDefault();
        form.reportValidity();
      }
    });
    form.addEventListener('reset', function () { texts.forEach(input => input.setCustomValidity('')); });
  }
  const print = document.getElementById('print-pass');
  if (print) {
    print.hidden = false;
    print.addEventListener('click', function () { window.print(); });
  }
  const back = document.getElementById('edit-form');
  if (back) {
    back.hidden = false;
    back.addEventListener('click', function () { window.history.back(); });
  }
});

// jQuery: conditional team fields, game/mode options, live preview and progress.
if (window.jQuery) {
  $(function () {
    const $form = $('#registration-form');
    if (!$form.length) return;

    const teamSizes = { Solo: 1, Duo: 2, Squad: 4, 'Team of 5': 5 };
    const $mode = $('#mode');
    const $game = $('#game');

    function updateRoster() {
      const game = $game.val();
      const validModes = game === 'Valorant' ? ['Team of 5'] : ['Solo', 'Duo', 'Squad'];
      if (game === 'Valorant') {
        $mode.val('Team of 5');
      } else if (game && !validModes.includes($mode.val())) {
        $mode.val('');
      }
      $mode.find('option').each(function () {
        this.disabled = this.value !== '' && !!game && !validModes.includes(this.value);
      });

      const teammates = Math.max(0, (teamSizes[$mode.val()] || 1) - 1);
      $('#team-fields').prop('hidden', teammates === 0);
      $('#team_name').prop({ required: teammates > 0, disabled: teammates === 0 });
      $('#team-name-label .conditional-star').prop('hidden', teammates === 0);
      $('.teammate').each(function (index) {
        const needed = index < teammates;
        $(this).prop('hidden', !needed);
        $(this).find('input').prop({ required: needed, disabled: !needed });
        $(this).find('.conditional-star').prop('hidden', !needed);
      });
      $('#mode-help').text(game === 'Valorant' ? 'Valorant: captain + four teammates.' :
        game ? 'Choose solo, duo or a squad of four.' : 'Valorant requires five players. Choose a game to continue.');
    }

    function updatePreview() {
      $('#preview-name').text($('#username').val().trim() || 'Your gamer tag');
      $('#preview-game').text($game.val() || 'Not selected');
      $('#preview-mode').text($mode.val() || 'Not selected');
      const required = $form.find('[required]:enabled').toArray();
      const complete = required.filter(function (el) {
        return el.checkValidity() && (el.type === 'checkbox' ? el.checked : el.value.trim() !== '');
      }).length;
      const percent = required.length ? Math.round(complete / required.length * 100) : 0;
      $('#progress').val(percent);
      $('#progress-text').text(percent + '%');
    }

    $game.add($mode).on('change', function () { updateRoster(); updatePreview(); });
    $form.on('input change', 'input, select', updatePreview);
    $form.on('reset', function () {
      setTimeout(function () { updateRoster(); updatePreview(); }, 0);
    });
    $('.game-select').on('click', function () {
      $game.val($(this).data('game'));
      updateRoster();
      updatePreview();
    });

    $('#sample').prop('hidden', false).on('click', function () {
      $('#full_name').val('Sample Player');
      $('#username').val('NovaRider');
      $('#email').val('player@example.com');
      $('#college').val('Example Engineering College');
      $game.val('BGMI');
      $mode.val('Squad');
      $('#experience').val('Intermediate');
      $('#session').val('Evening');
      updateRoster();
      $('#team_name').val('Neon Squad');
      $('#player1').val('PixelStorm');
      $('#player2').val('EchoByte');
      $('#player3').val('LunarRush');
      $('#player4').val('');
      $('input[name=confirm]').prop('checked', false);
      $form.find('input,select').each(function () {
        this.dispatchEvent(new Event('input', { bubbles: true }));
      });
      updatePreview();
    });
    updateRoster();
    updatePreview();
  });
}
