/**
 * Carenderia Project - Main JavaScript Integration
 * Patatakbuhin nito ang mga dynamic animations at UI feedbacks.
 */

document.addEventListener("DOMContentLoaded", function () {
    console.log("🍳 Carenderia Main JavaScript: System Connected Successfully!");

    // 1. AUTO-DISMISS ALERTS
    // Kung may lumabas na tagumpay o maling mensahe (Bootstrap Alerts),
    // awtomatiko itong mawawala pagkatapos ng 4 na segundo para hindi harang sa screen.
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            // Gumamit ng built-in Bootstrap fade out transition element
            if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            } else {
                // Fallback kung sakaling hindi pa loaded ang Bootstrap JS
                alert.style.display = 'none';
            }
        }, 4000); // 4000 milliseconds = 4 segundo
    });

    // 2. IMAGE HOVER EFFECTS SAFETY (Optional Helper)
    // Sinisiguro nito na kung may sirang image path, hindi magbe-break ang card layout
    const images = document.querySelectorAll('img');
    images.forEach(function (img) {
        img.addEventListener('error', function () {
            // Kung mag-404 ang mismong image file, papalitan nito ng default logo placeholder
            if (!img.src.includes('default-food.jpg')) {
                img.src = '/carenderia/assets/uploads/default-food.jpg';
            }
        });
    });
});