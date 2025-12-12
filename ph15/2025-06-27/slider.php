<?php
// This file contains the HTML and JavaScript for the Fast View Slider.
// It expects the $news variable to be available from the including script (e.g., index.php).

// Ensure $news is an array, even if empty, to prevent errors if not set
if (!isset($news) || !is_array($news)) {
    $news = [];
}

// Number of slides to show at once (must match JS slidesPerPage)
$slidesPerPage = 3;
$totalNewsItems = count($news);

// Prepare slides for infinite loop: prepend last few, append first few
$clonedNews = [];

// Prepend clones of the last slides
if ($totalNewsItems > 0) {
    for ($i = 0; $i < $slidesPerPage; $i++) {
        $clonedNews[] = $news[$totalNewsItems - $slidesPerPage + $i];
    }
}
// Add original slides
$clonedNews = array_merge($clonedNews, $news);

// Append clones of the first slides
if ($totalNewsItems > 0) {
    for ($i = 0; $i < $slidesPerPage; $i++) {
        $clonedNews[] = $news[$i];
    }
}

?>

<!-- Fast View Slider Section -->
<section class="fast-view-slider-section">
    <div class="slider-container">
        <div class="slides-wrapper">
            <?php foreach ($clonedNews as $index => $item): ?>
                <div class="slide">
                    <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
                    <div class="slide-overlay">
                        <h3><?= htmlspecialchars($item['title']) ?></h3>
                        <?php if (!empty($item['description'])): ?>
                            <p class="slide-description"><?= htmlspecialchars($item['description']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="nav-button prev" aria-label="Previous slide"><i class="fas fa-chevron-left"></i></button>
        <button class="nav-button next" aria-label="Next slide"><i class="fas fa-chevron-right"></i></button>
    </div>
    <div class="dots-container">
        <?php foreach ($news as $index => $item): // Dots only for original items ?>
            <span class="dot" data-index="<?= $index ?>" aria-label="Go to slide <?= $index + 1 ?>"></span>
        <?php endforeach; ?>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const slidesWrapper = document.querySelector('.slides-wrapper');
        const slides = document.querySelectorAll('.slide');
        const prevButton = document.querySelector('.nav-button.prev');
        const nextButton = document.querySelector('.nav-button.next');
        const dotsContainer = document.querySelector('.dots-container');
        const dots = document.querySelectorAll('.dot');
        const sliderContainer = document.querySelector('.slider-container'); // Get the slider container

        const slidesPerPage = 3; // Must match PHP $slidesPerPage
        const totalOriginalSlides = <?= $totalNewsItems ?>;
        const numClones = slidesPerPage; // Number of slides cloned at each end

        // Initial index points to the first actual slide (after the prepended clones)
        let currentIndex = numClones;
        let isTransitioning = false; // Flag to prevent rapid clicks during transition
        let autoSlideInterval; // Variable to hold the interval ID
        const autoSlideDelay = 4000; // 4 seconds, 4000 milliseconds

        // Function to update the slider position
        const updateSlider = (smoothTransition = true) => {
            const firstSlide = slides[0];
            if (!firstSlide) return;

            const slideWidth = firstSlide.offsetWidth;
            const gap = parseFloat(window.getComputedStyle(slidesWrapper).getPropertyValue('gap'));
            const offset = (slideWidth + gap) * currentIndex;

            slidesWrapper.style.transition = smoothTransition ? 'transform 0.5s ease-in-out' : 'none';
            slidesWrapper.style.transform = `translateX(-${offset}px)`;

            // Update active dot based on original slide index
            dots.forEach((dot, index) => {
                // Map current index to original index for dot highlighting
                const originalIndex = (currentIndex - numClones + totalOriginalSlides) % totalOriginalSlides;
                if (index === originalIndex) {
                    dot.classList.add('active');
                } else {
                    dot.classList.remove('active');
                }
            });
        };

        // Function to start the auto-slide
        const startAutoSlide = () => {
            clearInterval(autoSlideInterval); // Clear any existing interval
            autoSlideInterval = setInterval(() => {
                nextButton.click();
            }, autoSlideDelay);
        };

        // Function to stop the auto-slide
        const stopAutoSlide = () => {
            clearInterval(autoSlideInterval);
        };

        // Handle transition end for infinite looping
        slidesWrapper.addEventListener('transitionend', () => {
            isTransitioning = false; // Reset flag after transition
            // Check if we are on a cloned slide and need to teleport
            if (currentIndex >= totalOriginalSlides + numClones) {
                currentIndex = numClones + (currentIndex - (totalOriginalSlides + numClones));
                updateSlider(false); // Teleport without transition
            } else if (currentIndex < numClones) {
                currentIndex = totalOriginalSlides + currentIndex;
                updateSlider(false); // Teleport without transition
            }
        });

        // Handle next button click
        nextButton.addEventListener('click', () => {
            if (isTransitioning) return; // Prevent multiple clicks
            isTransitioning = true;
            currentIndex++;
            updateSlider();
            stopAutoSlide(); // Stop auto-slide on manual interaction
            startAutoSlide(); // Restart after interaction
        });

        // Handle previous button click
        prevButton.addEventListener('click', () => {
            if (isTransitioning) return; // Prevent multiple clicks
            isTransitioning = true;
            currentIndex--;
            updateSlider();
            stopAutoSlide(); // Stop auto-slide on manual interaction
            startAutoSlide(); // Restart after interaction
        });

        // Handle dot click
        dots.forEach(dot => {
            dot.addEventListener('click', (event) => {
                if (isTransitioning) return;
                isTransitioning = true;
                const targetOriginalIndex = parseInt(event.target.dataset.index);
                currentIndex = numClones + targetOriginalIndex; // Adjust to cloned index
                updateSlider();
                stopAutoSlide(); // Stop auto-slide on manual interaction
                startAutoSlide(); // Restart after interaction
            });
        });

        // Pause auto-slide on mouse over the slider container
        sliderContainer.addEventListener('mouseover', stopAutoSlide);
        // Resume auto-slide on mouse out from the slider container
        sliderContainer.addEventListener('mouseout', startAutoSlide);


        // Initial update to set the correct position and active dot
        updateSlider(false); // Initial position without transition

        // Start auto-slide when the page loads
        startAutoSlide();

        // Recalculate slider position on window resize
        window.addEventListener('resize', () => {
            updateSlider(false); // Teleport on resize to avoid weird transitions
        });
    });
</script>
