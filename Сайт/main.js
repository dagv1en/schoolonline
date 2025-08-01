
const modalTriggers = document.querySelectorAll('.js-modal-trigger');
const modals = document.querySelectorAll('.modal');

modalTriggers.forEach(trigger => {
    trigger.addEventListener('click', () => {
        document.getElementById('applicationModal').style.display = 'block';
    });
});


document.querySelectorAll('.modal-close, .modal').forEach(element => {
    element.addEventListener('click', (e) => {
        if (e.target === element || e.target.classList.contains('modal-close')) {
            element.style.display = 'none';
        }
    });
});


document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', (e) => {
        const phoneInput = form.querySelector('input[type="tel"]');
        if (!/^\+?[0-9\s-]{7,}$/.test(phoneInput.value)) {
            e.preventDefault();
            alert('Некорректный номер телефона!');
        }
    });
});

document.querySelectorAll('.pricing-card').forEach(card => {
    card.addEventListener('click', function() {
        document.querySelectorAll('.pricing-card').forEach(c => c.classList.remove('active'));
        this.classList.add('active');
    });
});


// document.querySelectorAll("#addToSchoolButton").forEach((b) => {
//   b.addEventListener("click", () => {
//     document.querySelector("#modalBackground").classList.remove("hidden");
//     document.querySelector("#addToSchool").classList.remove("hidden");

//     document.querySelector("#modalBackground").addEventListener("click", () => {
//       document.querySelector("#modalBackground").classList.add("hidden");
//       document.querySelector("#addToSchool").classList.add("hidden");
//       document.querySelector("#login").classList.add("hidden");
//     });

//     document.querySelector("#addToSchool").addEventListener("click", (e) => {
//       e.stopPropagation();
//     });
//   });
// });

// document.querySelector("#haveAccount").addEventListener("click", () => {
//   document.querySelector("#addToSchool").classList.add("hidden");
//   document.querySelector("#login").classList.remove("hidden");
//   document.querySelector("#login").addEventListener("click", (e) => {
//     e.stopPropagation();
//   });
// });

// document.querySelector("#sendTicket").addEventListener("click", () => {
//   document.querySelector("#addToSchool").classList.add("hidden");
//   document.querySelector("#sendedTicket").classList.remove("hidden");
//   document.querySelector("#sendedTicket").addEventListener("click", (e) => {
//     e.stopPropagation();
//   });
// });

// document.querySelector("#closeModals").addEventListener("click", () => {
//   document.querySelector("#modalBackground").classList.add("hidden");
//   document.querySelector("#sendedTicket").classList.add("hidden");
// });
