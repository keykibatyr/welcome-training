import './bootstrap';
import Typograf from 'typograf';

document.addEventListener('DOMContentLoaded', () => {
  console.log('typograf init'); // <-- обязано появиться в консоли

    var tp = new Typograf({locale: ['ru', 'en-US']});
    document.querySelectorAll('.js-typograf').forEach(elem => {
            elem.innerHTML = tp.execute(elem.innerHTML);
    });
});

console.log('JS loaded');
console.log('JS loaded');