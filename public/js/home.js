document.querySelector(".btn").addEventListener("click", function() {
    alert("Kamu akan menuju halaman Laravel!"); });

    document.addEventListener("DOMContentLoaded", function () {
        const image = document.querySelector(".image-section img");
        if (image) {
            image.style.opacity = 0;
            image.style.transform = "translateY(40px)";
            setTimeout(() => {
                image.style.transition = "all 0.8s ease";
                image.style.opacity = 1;
                image.style.transform = "translateY(0)";
            }, 200);
        }
    });
    
