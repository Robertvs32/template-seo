const btnHamb = document.getElementById('btnHamb');
const nav = document.getElementById('nav');

btnHamb.addEventListener('click', () => {
    nav.classList.toggle('active');

    btnHamb.classList.toggle('active');
})

