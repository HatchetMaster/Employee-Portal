const burgerButton = document.getElementById('burger-button');
const navMenu = document.querySelector('.nav-menu');
const burgerIcon = document.querySelector('.burger-icon');
const submitButton = document.getElementById('submit-button');


function digitsOnly(s) {
    return s.replace(/\D+/g, '');
}
function applyFieldFormatters() {
    var ssnInput = document.querySelector('input[name="ssn"]');
    var phoneInput = document.querySelector('input[name="phone"]');
    var salaryInput = document.querySelector('input[name="salary"]');
    if (ssnInput) {
        ssnInput.addEventListener('input', function (e) {
            var d = digitsOnly(e.target.value).slice(0, 9);
            var parts = [];
            if (d.length > 0) parts.push(d.slice(0, 3));
            if (d.length > 3) parts.push(d.slice(3, 5));
            if (d.length > 5) parts.push(d.slice(5, 9));
            e.target.value = parts.join('-');
        });
    }
    if (phoneInput) {
        phoneInput.addEventListener('input', function (e) {
            var d = digitsOnly(e.target.value).slice(0, 10);
            var out = '';
            if (d.length > 0) out = '(' + d.slice(0, 3);
            if (d.length >= 3) out = out + ') ';
            if (d.length >= 4) out = out + d.slice(3, 6);
            if (d.length >= 6) out = out + '-' + d.slice(6, 10);
            e.target.value = out;
        });
    }
    if (salaryInput) {
        salaryInput.addEventListener('blur', function (e) {
            var num = parseFloat(e.target.value);
            if (!isNaN(num)) {
                                e.target.value = num.toFixed(2);
            }
        });
    }
}
document.addEventListener('DOMContentLoaded', applyFieldFormatters);
