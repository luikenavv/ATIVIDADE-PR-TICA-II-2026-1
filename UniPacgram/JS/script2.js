document.addEventListener('DOMContentLoaded', function () {
    const likeButtons = document.querySelectorAll('.like-btn');

    likeButtons.forEach(function (button) {
        const postId = button.dataset.postId;
        const counter = button.querySelector('.like-count');
        const storageKey = 'unipacgram_like_' + postId;

        const savedLikes = localStorage.getItem(storageKey);
        if (savedLikes !== null) {
            counter.textContent = savedLikes;
        }

        button.addEventListener('click', function () {
            const newValue = Number(counter.textContent) + 1;
            counter.textContent = newValue;
            localStorage.setItem(storageKey, String(newValue));
        });
    });
});
