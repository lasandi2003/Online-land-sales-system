
            const slides = document.querySelector('.slides');
            const slide = document.querySelectorAll('.slide');
            let currentIndex = 0;
    
            document.getElementById('next').addEventListener('click', () => {
                if (currentIndex < slide.length - 1) {
                    currentIndex++;
                    slides.style.transform = `translateX(-${currentIndex * 100 / slide.length}%)`;
                }
            });
    
            document.getElementById('prev').addEventListener('click', () => {
                if (currentIndex > 0) {
                    currentIndex--;
                    slides.style.transform = `translateX(-${currentIndex * 100 / slide.length}%)`;
                }
            });
            // Function to simulate a click on the "Next" button
        function autoNext() {
            document.getElementById('next').click();
        }

        // Set an interval to automatically click the "Next" button every 3 seconds
        setInterval(autoNext, 1000);

        /*Search*/
        
        