var countDownDate = new Date("Jan 1, 2026 00:00:00").getTime();
const win = document.getElementById("winner")
const loader = document.querySelector(".loader-con")

var x = setInterval(function() {

    var counter = document.querySelector("#countDown");
    var now = new Date().getTime();

    var distance = countDownDate - now;

    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

    counter.innerHTML = days + " أيام " + hours + " ساعات "
    + minutes + " دقائق " + seconds + " ثواني ";

    if (distance < 0) {
        clearInterval(x);
        counter.innerHTML = "انتهي السحب";
        win.style.display = "inline-block";
    }
}, 1000);

var myModal = new bootstrap.Modal(document.getElementById('modal'), {
    keyboard : false
});

win.addEventListener('click', () => {
    loader.style.display = "block";
    setTimeout(function(){
        myModal.show();
        loader.style.display = "none";
    },3000)
    });