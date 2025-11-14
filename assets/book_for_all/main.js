(function ($) {
  $('#pay-via-upi-btn').on('click', () => {
    if ($('#bank-transfer-btn').hasClass('active')) {
      $('#bank-transfer-btn').removeClass('active');
    }
    if (!$('#bank-details').hasClass('hide')) {
      $('#bank-details').addClass('hide');
    }
    $('#qr-section').removeClass('hide');
    if (!$('#pay-via-upi-btn').hasClass('active')) {
      $('#pay-via-upi-btn').addClass('active');
    }
  });
  $('#bank-transfer-btn').on('click', () => {
    if ($('#pay-via-upi-btn').hasClass('active')) {
      $('#pay-via-upi-btn').removeClass('active');
    }
    if (!$('#qr-section').hasClass('hide')) {
      $('#qr-section').addClass('hide');
    }
    $('#bank-details').removeClass('hide');
    if (!$('#bank-transfer-btn').hasClass('active')) {
      $('#bank-transfer-btn').addClass('active');
    }
  });
})(jQuery);

function download(url, filename) {
  fetch(url).then(function (t) {
    return t.blob().then((b) => {
      var a = document.createElement('a');
      a.href = URL.createObjectURL(b);
      a.setAttribute('download', filename);
      a.click();
    });
  });
}

function validate(id, value, label) {
  let msg = '';
  switch (id) {
    case 'name':
      if (!value || value.trim().length === 0) {
        msg = label + ' required';
      }
      break;
    case 'mobile-number':
      const mobileNumberPattern = /^[0-9]{10}$/;
      if (!mobileNumberPattern.test(value)) {
        msg = 'Mobile Number must be a 10-digit number.';
      }
      break;
    case 'email':
      const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;
      if (!emailPattern.test(value)) {
        msg = 'Please enter a valid email address.';
      }
      break;
  }
  return msg;
}

function submitBookADemoForm() {
  const form = document.getElementById('book-demo-form');
  form.classList.remove('was-validated');
  const firstName = document.getElementById('bd-first-name').value;
  const lastName = document.getElementById('bd-last-name').value;
  const organization = document.getElementById('bd-organization-name').value;
  const mobileNumber = document.getElementById('bd-mobile-number').value;
  const emailAddress = document.getElementById('bd-email').value;
  const firstNameMsg = validate('name', firstName, 'First Name');
  const lastNameMsg = validate('name', lastName, 'Last Name');
  const organizationMsg = validate('name', organization, 'Organization Name');
  const mobileNumberMsg = validate('mobile-number', mobileNumber);
  const emailAddressMsg = validate('email', emailAddress);

  document.getElementById('bd-first-name-error').innerText = firstNameMsg;
  document.getElementById('bd-last-name-error').innerText = lastNameMsg;
  document.getElementById('bd-organization-name-error').innerText =
    organizationMsg;
  document.getElementById('bd-mobile-number-error').innerText = mobileNumberMsg;
  document.getElementById('bd-email-error').innerText = emailAddressMsg;
  form.classList.add('was-validated');

  if (
    firstNameMsg !== '' ||
    lastNameMsg !== '' ||
    organizationMsg !== '' ||
    mobileNumberMsg !== '' ||
    emailAddressMsg !== ''
  ) {
    return false;
  }

  var formData = {
    'First Name': firstName,
    'Last Name': lastName,
    'Organization Name': organization,
    'Mobile Number': mobileNumber,
    'Email Address': emailAddress,
    'I have a different requirement': document.getElementById(
      'bd-different-requirement'
    ).value,
  };

  alert('Demo booking request sent successfully');
  download('assets/pdf/SocioNXt_Brochure.pdf', 'SocioNXt_Brochure.pdf');

  document.getElementById('bd-first-name').value = '';
  document.getElementById('bd-last-name').value = '';
  document.getElementById('bd-organization-name').value = '';
  document.getElementById('bd-mobile-number').value = '';
  document.getElementById('bd-email').value = '';
  document.getElementById('bd-different-requirement').value = '';
  form.classList.remove('was-validated');
}
