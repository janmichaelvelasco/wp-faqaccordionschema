<?php
/**
 * Template for the FAQ Accordion Block with FAQPage Schema
 */

// Load field values.
$faq_items = get_field('faq_items');

if (!empty($faq_items)) :
?>
    <div class="faq-accordion" itemscope itemtype="https://schema.org/FAQPage">
        <?php foreach ($faq_items as $index => $faq) : ?>
            <div class="faq-item" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                <button
                    class="faq-question <?php echo $index === 0 ? 'active' : ''; ?>"
                    itemprop="name"
                    aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                >
                    <span class="faq-question-text"><?php echo esc_html($faq['question']); ?></span>
                    <span class="faq-icon"><?php echo $index === 0 ? '−' : '+'; ?></span>
                </button>
                <div
                    class="faq-answer"
                    itemscope
                    itemprop="acceptedAnswer"
                    itemtype="https://schema.org/Answer"
                    style="<?php echo $index === 0 ? 'display:block;' : 'display:none;'; ?>"
                >
                    <div itemprop="text">
                        <?php echo wp_kses_post($faq['answer']); ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <style>
        .faq-accordion {
            border-left: none;
        }

        .faq-accordion .faq-item {
            margin-bottom: 10px;
            border: 1px solid #dcdcdc;
        }

        .faq-accordion .faq-question {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: left;
            background-color: #0b2e52; /* match footer dark blue */
            color: #ffffff;
            border: none;
            padding: 15px 20px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .faq-accordion .faq-question:hover,
        .faq-accordion .faq-question:focus {
            outline: none;
            background-color: #133d6e; /* slightly lighter blue on hover */
        }

        .faq-accordion .faq-question.active {
            background-color: #133d6e; /* active state color */
        }

        .faq-accordion .faq-question .faq-icon {
            font-size: 1.5rem;
            line-height: 1;
            margin-left: 15px;
        }

        .faq-accordion .faq-answer {
            padding: 15px 20px;
            background: #f9f9f9;
            color: #333;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const questions = document.querySelectorAll('.faq-accordion .faq-question');

            questions.forEach(function (question) {
                question.addEventListener('click', function () {
                    questions.forEach(btn => {
                        btn.classList.remove('active');
                        btn.setAttribute('aria-expanded', 'false');
                        const icon = btn.querySelector('.faq-icon');
                        if (icon) icon.textContent = '+';
                        const answer = btn.nextElementSibling;
                        if (answer) answer.style.display = 'none';
                    });

                    this.classList.add('active');
                    this.setAttribute('aria-expanded', 'true');
                    const icon = this.querySelector('.faq-icon');
                    if (icon) icon.textContent = '−';
                    const answer = this.nextElementSibling;
                    if (answer) answer.style.display = 'block';
                });
            });
        });
    </script>
<?php endif; ?>
