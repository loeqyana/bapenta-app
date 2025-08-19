document.getElementById('formKunjungan').addEventListener('submit', function (e) {
  const inputs = document.querySelectorAll('input[type="text"]');
  let valid = true;

  inputs.forEach(input => {
    if (!input.value.trim()) {
      input.style.borderColor = 'red';
      valid = false;
    } else {
      input.style.borderColor = '#ccc';
    }
  });

  if (!valid) {
    e.preventDefault();
    alert('Harap isi semua kolom dengan benar.');
  }
});
