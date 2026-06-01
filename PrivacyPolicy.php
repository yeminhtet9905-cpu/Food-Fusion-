<?php
    include('Connection.php');
    session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Privacy Policy</title>
    <link rel="stylesheet" type="text/css" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include('UserNavBar.php'); ?>

    <main class="policy-page">
        <section class="policy-hero">
            <div class="policy-hero__content">
                <h1>Privacy Policy</h1>
                <p>At Food Fusion, we value and respect your privacy. This Privacy Policy explains how we collect, use, store, and protect personal information when you visit or interact with our website.</p>
            </div>
        </section>

        <section class="policy-content">
            <article>
                <h2>Ethical Data Collection</h2>
                <p>Food Fusion collects personal information only through lawful and ethical methods. Where necessary, information is collected with the awareness and consent of the individual. We clearly explain the purpose of collecting personal data either before or at the time it is obtained.</p>
            </article>

            <article>
                <h2>How We Use Personal Information</h2>
                <p>The personal information we collect is used strictly for the purposes identified by Food Fusion, including providing our services and supporting related activities. We do not use or share personal data for other purposes unless we receive permission from the individual or are required to do so by law.</p>
            </article>

            <article>
                <h2>Accuracy and Security</h2>
                <p>We ensure that all personal data collected is relevant, accurate, complete, and kept up to date to meet its intended purpose. Reasonable security measures are in place to safeguard personal information against loss, theft, unauthorized access, misuse, alteration, or disclosure.</p>
            </article>

            <article>
                <h2>Transparency and Retention</h2>
                <p>Food Fusion is committed to transparency and makes information about our privacy practices readily available to users. Personal information is retained only for as long as necessary to fulfill the purposes for which it was collected.</p>
            </article>

            <article>
                <h2>Policy Updates</h2>
                <p>We conduct our operations in accordance with these privacy principles to maintain the confidentiality and integrity of personal data. Food Fusion reserves the right to update or modify this Privacy Policy at any time at its discretion. Any changes will be reflected on this page.</p>
            </article>
        </section>
    </main>

    <?php include('Footer.php'); ?>
</body>
</html>
