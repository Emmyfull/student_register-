document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('studentForm');
  const errorsContainer = document.getElementById('errors');

  form.addEventListener('submit', (event) => {
    errorsContainer.textContent = '';
    const formData = new FormData(form);
    const errors = [];

    if (!formData.get('first_name').trim()) errors.push('First name is required.');
    if (!formData.get('last_name').trim()) errors.push('Last name is required.');

    const email = formData.get('email').trim();
    if (!email) {
      errors.push('Email is required.');
    } else if (!/^[\w-.]+@[\w-]+\.[a-zA-Z]{2,}$/.test(email)) {
      errors.push('Email format appears invalid.');
    }

    const phone = formData.get('phone').trim();
    if (!phone) {
      errors.push('Phone is required.');
    } else if (!/^[0-9+\- ]{7,20}$/.test(phone)) {
      errors.push('Phone must contain digits and may include +, -, spaces.');
    }

    const password = formData.get('password');
    if (password.length < 6) errors.push('Password must be at least 6 characters.');

    const age = Number(formData.get('age'));
    if (!age || age < 5 || age > 120) errors.push('Age must be between 5 and 120.');

    if (!formData.get('country')) errors.push('Country is required.');
    if (!formData.get('gender')) errors.push('Gender is required.');
    if (!formData.get('school').trim()) errors.push('School is required.');
    if (!formData.get('department').trim()) errors.push('Department is required.');
    if (!formData.get('class').trim()) errors.push('Class is required.');

    if (errors.length > 0) {
      event.preventDefault();
      errorsContainer.innerHTML = errors.map((err) => `<div>• ${err}</div>`).join('');
    }
  });
});
