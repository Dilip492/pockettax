<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link
        rel="stylesheet"
        href="https://unpkg.com/aos@2.3.4/dist/aos.css">
</head>

<style>
    .tax-banner-section {
        position: relative;
        height: 100vh;
        min-height: 900px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        overflow: hidden;
    }

    .tax-banner-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: url('images/home_bann.jpg');
        background-size: cover;
        background-position: center;
        animation:
            taxSliderAnimation 15s infinite,
            taxZoomAnimation 15s infinite;
        z-index: -2;
    }

    .tax-banner-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, .55);
        z-index: -1;
    }

    .tax-banner-wrapper {
        width: 100%;
        max-width: 1200px;
        margin: auto;
        padding: 0 50px;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        text-align: right;
    }

    .tax-banner-subtitle {
        color: #f5a623;
        font-size: 20px;
        letter-spacing: 3px;
        margin-bottom: 20px;
        text-transform: uppercase;
    }

    .tax-banner-title {
        color: #ffffff;
        font-size: 72px;
        font-weight: 800;
        line-height: 1.2;
        max-width: 650px;
    }

    #tax-rotating-text {
        display: block;
        color: #f5a623;
        transition: .4s ease;
    }

    .tax-banner-description {
        color: #ffffff;
        font-size: 20px;
        max-width: 600px;
        margin: 30px 0;
        line-height: 1.8;
    }

    .tax-banner-button {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #f5a623;
        color: #ffffff;
        text-decoration: none;
        padding: 18px 40px;
        border-radius: 12px;
        font-weight: 600;
        transition: .4s;
    }

    .tax-banner-button:hover {
        background: #ffffff;
        color: #0d233f;
    }

    @keyframes taxSliderAnimation {

        0%,
        30% {
            background-image: url('https://taxbyash.com/wp-content/uploads/2023/01/homeb_2.jpg');
        }

        33%,
        63% {
            background-image: url('https://taxbyash.com/wp-content/uploads/2023/01/homeb_1.jpg');
        }

        66%,
        100% {
            background-image: url('https://taxbyash.com/wp-content/uploads/2022/12/home_bann.jpg');
        }
    }

    @keyframes taxZoomAnimation {
        0% {
            transform: scale(1);
        }

        100% {
            transform: scale(1.15);
        }
    }

    @media (max-width:768px) {

        .tax-banner-section {
            min-height: 700px;
        }

        .tax-banner-wrapper {
            text-align: center;
            align-items: center;
            padding: 20px;
        }

        .tax-banner-title {
            font-size: 42px;
        }

        .tax-banner-description {
            font-size: 16px;
        }

        .tax-banner-button {
            padding: 15px 30px;
        }
    }
</style>

<body>

    
</body>

<script>
    const taxTextList = [
        "A Professional Team",
        "Serving Across Canada",
        "Paperless Service"
    ];

    let taxCounter = 0;

    const taxTextElement =
        document.getElementById("tax-rotating-text");

    setInterval(() => {

        taxCounter++;

        if (taxCounter >= taxTextList.length) {
            taxCounter = 0;
        }

        taxTextElement.style.opacity = "0";

        setTimeout(() => {

            taxTextElement.innerHTML =
                taxTextList[taxCounter];

            taxTextElement.style.opacity = "1";

        }, 300);

    }, 2500);
</script>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<script>
    AOS.init({
        duration: 1200,
        once: true
    });
</script>

</html>