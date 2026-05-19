let seconds = 10;
let count = document.getElementById("count");

let timer = setInterval(() => {
    seconds--;
    count.textContent = seconds;

    if (seconds <= 0) {
        clearInterval(timer);
        window.location.href = "index.php";
    }
}, 1000);