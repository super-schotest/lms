<style>
    .faq_container {
        width: 100%;
        border: 1px solid #e7e7e7;
        padding: .5rem 1rem;
        margin-bottom: 1rem;
        background-color: white !important;
    }

    .faq_question,
    .faq_question:hover {
        width: 100%;
        display: block;
        text-decoration: none !important;
        color: #222;
        cursor: pointer;
    }

    .faq_answer {
        width: 100%;
        font-size: .9rem;
        padding: .5rem 1rem;
    }
</style>
<main style="margin-top: 4rem;">
    <div class="container">
        <h2>Frequently Asked Questions</h2>
        <?php
        $i = 1;
        foreach ($faqs as $faq) : ?>
            <div class="faq_container">
                <a class="faq_question" data-toggle="collapse" data-target="#<?php echo $i; ?>"> <?php echo $faq['que']; ?></a>
                <div id="<?php echo $i; ?>" class="collapse faq_answer">
                    <?php echo $faq['ans']; ?>
                </div>
            </div>
            <?php $i++; ?>
        <?php endforeach; ?>
    </div>
</main>