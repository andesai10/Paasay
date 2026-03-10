const img = document.getElementById("paasay-img");

window.addEventListener("scroll", () => {
    let start = 300;  // when to begin floating

    if (window.scrollY > start) {
        let move = (window.scrollY - start) * 0.4; 
        img.style.transform = `translateY(-${move}px)`;
    } else {
        img.style.transform = "translateY(0)";
    }
});


