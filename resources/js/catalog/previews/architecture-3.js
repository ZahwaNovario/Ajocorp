(function () {
    'use strict';

    function init(root) {
        // Hero reveal
        var hero = root.querySelector('.ruang-hero');
        if (hero) {
            window.setTimeout(function () {
                hero.classList.add('is-loaded');
            }, 150);
        }

        // Material sample box toggle
        var sampleToggle = root.querySelector('[data-sample-toggle]');
        var sampleDetail = root.querySelector('[data-sample-detail]');
        if (sampleToggle && sampleDetail) {
            sampleToggle.addEventListener('click', function () {
                var willOpen = sampleDetail.hidden;
                sampleDetail.hidden = !willOpen;
                sampleToggle.textContent = willOpen ? 'Tutup' : 'Pesan Sampel';
                sampleToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });
        }

        // Interior style quiz
        var quiz = root.querySelector('[data-quiz]');
        if (quiz) {
            var questionnaire = quiz.querySelector('[data-quiz-questionnaire]');
            var resultEl = quiz.querySelector('[data-quiz-result]');
            var questions = Array.prototype.slice.call(quiz.querySelectorAll('[data-quiz-question]'));
            var progress = quiz.querySelector('[data-quiz-progress]');
            var resultStyleEl = quiz.querySelector('[data-quiz-result-style]');
            var resultDescEl = quiz.querySelector('[data-quiz-result-desc]');
            var resultLink = quiz.querySelector('[data-quiz-result-link]');
            var resetButton = quiz.querySelector('[data-quiz-reset]');

            var quizStyles = [];
            var quizDescriptions = {};
            try {
                quizStyles = JSON.parse(quiz.dataset.quizStyles || '[]');
                quizDescriptions = JSON.parse(quiz.dataset.quizDescriptions || '{}');
            } catch (error) {
                quizStyles = [];
                quizDescriptions = {};
            }

            var currentStep = 0;
            var answers = [];
            var done = false;

            function showQuestion(index) {
                questions.forEach(function (questionEl) {
                    questionEl.hidden = Number(questionEl.dataset.quizQuestion) !== index;
                });
                if (progress && questions.length) {
                    progress.style.width = (((index + 1) / questions.length) * 100) + '%';
                }
            }

            function finishQuiz() {
                done = true;
                var counts = quizStyles.map(function () {
                    return 0;
                });
                answers.forEach(function (answer) {
                    if (counts[answer] !== undefined) {
                        counts[answer] += 1;
                    }
                });
                var maxIdx = 0;
                counts.forEach(function (count, index) {
                    if (count > counts[maxIdx]) {
                        maxIdx = index;
                    }
                });
                var style = quizStyles[maxIdx] || '';
                if (questionnaire) {
                    questionnaire.hidden = true;
                }
                if (resultEl) {
                    resultEl.hidden = false;
                }
                if (resultStyleEl) {
                    resultStyleEl.textContent = style;
                }
                if (resultDescEl) {
                    resultDescEl.textContent = quizDescriptions[style] || '';
                }
                if (resultLink) {
                    resultLink.textContent = 'Lihat Proyek ' + style;
                }
            }

            function answerQuiz(optionIndex) {
                if (done) {
                    return;
                }
                answers.push(optionIndex);
                if (currentStep < questions.length - 1) {
                    currentStep += 1;
                    showQuestion(currentStep);
                } else {
                    finishQuiz();
                }
            }

            function resetQuiz() {
                answers = [];
                currentStep = 0;
                done = false;
                if (resultEl) {
                    resultEl.hidden = true;
                }
                if (questionnaire) {
                    questionnaire.hidden = false;
                }
                showQuestion(0);
            }

            questions.forEach(function (questionEl, questionIndex) {
                Array.prototype.slice.call(questionEl.querySelectorAll('[data-quiz-option]')).forEach(function (optionButton) {
                    optionButton.addEventListener('click', function () {
                        if (done || Number(questionEl.dataset.quizQuestion) !== currentStep) {
                            return;
                        }
                        answerQuiz(Number(optionButton.dataset.quizOption));
                    });
                });
                if (questionIndex === 0) {
                    showQuestion(0);
                }
            });

            if (resetButton) {
                resetButton.addEventListener('click', resetQuiz);
            }
        }

        // Gallery -> shared lightbox (opened through the preview event bus)
        Array.prototype.slice.call(root.querySelectorAll('[data-gallery-item]')).forEach(function (item) {
            item.addEventListener('click', function () {
                var index = Number(item.dataset.galleryItem) || 0;
                document.dispatchEvent(new CustomEvent('preview:lightbox-open', {
                    detail: { index: index },
                    bubbles: true
                }));
            });
        });
    }

    function boot() {
        var root = document.querySelector('[data-preview-root="architecture-3"]');
        if (root) {
            init(root);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
})();
