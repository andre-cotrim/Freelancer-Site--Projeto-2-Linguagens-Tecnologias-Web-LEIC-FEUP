document.addEventListener('DOMContentLoaded', function () {
    const reviews = document.querySelectorAll('.review-card');
    const showMoreBtn = document.getElementById('show-more-btn');
    const showLessBtn = document.getElementById('show-less-btn');
    let visibleCount = 3;

    showMoreBtn.addEventListener('click', function () {
        visibleCount += 3;
        let shown = 0;
        reviews.forEach((review, index) => {
            if (index < visibleCount) {
                review.classList.remove('hidden-review');
                shown++;
            }
        });
        if (shown >= reviews.length) {
            showMoreBtn.style.display = 'none';
        }
        showLessBtn.style.display = 'inline-block';
    });

    showLessBtn.addEventListener('click', function () {
        visibleCount = 3;
        reviews.forEach((review, index) => {
            if (index >= 3) {
                review.classList.add('hidden-review');
            }
        });
        showMoreBtn.style.display = 'inline-block';
        showLessBtn.style.display = 'none';
    });
});
