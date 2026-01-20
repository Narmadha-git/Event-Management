const container = document.querySelector('.container');
const signinBtn = document.querySelector('.signin-btn');
const loginBtn = document.querySelector('.login-btn');

signinBtn.addEventListener('click', () => {
    container.classList.add('active');
});

loginBtn.addEventListener('click', () => {
    container.classList.remove('active');
});