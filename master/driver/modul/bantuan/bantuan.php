<?php
include 'config.php';

$query_cs = "SELECT * FROM ajcs WHERE idcs = 1";
$result_cs = mysqli_query($conn, $query_cs);
?>
<style>
/* Parent container to ensure consistent width across all sections */
.content {
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    box-sizing: border-box;
}

/* Orders Container (gray border) */
.orders-container {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    border: 1px solid #e2e8f0; /* Gray border */
    transition: all 0.3s ease;
}

.orders-container:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}
.info-row .info-label i.fa-whatsapp {
    color: #25d366 !important; /* Hijau WhatsApp */
}

.accept-button.whatsapp {
    background-color: #25d366; /* Hijau WhatsApp */
    color: white;
}

.accept-button.whatsapp:hover {
    background-color: #20b058; /* Hijau WhatsApp lebih gelap saat hover */
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}
/* Form Title */
.form-title {
    color: #2d3748;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-title i {
    color: #e53e3e; /* Red icon */
}

/* Orders List */
.orders-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* Order Card (gray border) */
.order-card {
    background-color: #ffffff;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    padding: 20px;
    border: 1px solid #e2e8f0; /* Gray border */
    transition: all 0.3s ease;
    position: relative;
}

.order-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
}

/* Order Header */
.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 12px;
    border-bottom: 1px solid #f0f0f0;
}

.order-id {
    font-weight: 700;
    color: #2d3748;
    font-size: 16px;
    letter-spacing: 0.5px;
}

/* Order Info Compact */
.order-info-compact {
    margin-bottom: 15px;
}

.info-row {
    display: flex;
    margin-bottom: 12px;
    align-items: flex-start;
}

.info-label {
    width: 140px;
    color: #4a5568;
    font-size: 14px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
}

.info-label i {
    width: 16px;
    color: #e53e3e; /* Red icon */
}

.info-value {
    flex: 1;
    color: #2d3748;
    font-size: 14px;
    word-break: break-word;
}

.info-value a {
    color: #e53e3e; /* Red link color */
    text-decoration: none;
    transition: color 0.2s ease;
}

.info-value a:hover {
    color: #c0392b; /* Darker red on hover */
}

/* Status and Action */
.status-and-action {
    display: flex;
    justify-content: flex-end; /* Align button to the right */
    align-items: center;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #f0f0f0;
}

/* Accept Button */
.accept-button {
    padding: 10px 18px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background-color: #e53e3e; /* Red background */
    color: white;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.accept-button:hover {
    background-color: #c0392b; /* Darker red on hover */
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
}

/* Order Location (for empty state) */
.order-location {
    padding: 30px 0;
    text-align: center;
}

.location-value {
    color: #a0aec0;
    font-size: 16px;
    font-style: italic;
}

/* Header for Referral Program */
.orders-container header {
    margin-bottom: 20px;
}

.orders-container header h1 {
    color: #2d3748;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.orders-container header h1 i {
    color: #e53e3e; /* Red icon */
}

.orders-container header p {
    font-size: 16px;
    color: #4a5568;
    font-weight: 500;
}

/* Dashboard */
.dashboard {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 20px;
}

/* Card (base style for stats-card, info-card, share-card, benefit-card) */
.card {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    border: 1px solid #e2e8f0; /* Gray border */
    transition: all 0.3s ease;
    flex: 1;
    min-width: 250px;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

/* Stats Card */
.stats-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.stats-card i {
    color: #e53e3e; /* Red icon */
    font-size: 32px;
    margin-bottom: 10px;
}

.stats-card .number {
    font-size: 36px;
    font-weight: 700;
    color: #2d3748;
    margin-bottom: 8px;
}

.stats-card .label {
    font-size: 16px;
    font-weight: 500;
    color: #4a5568;
}

/* Info Card */
.info-card h2 {
    font-size: 20px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.info-card h2 i {
    color: #e53e3e; /* Red icon */
}

.info-item {
    margin-bottom: 15px;
}

.info-item .title {
    font-size: 14px;
    font-weight: 600;
    color: #4a5568;
    margin-bottom: 5px;
}

.info-item .code-value {
    font-size: 16px;
    font-weight: 700;
    color: #2d3748;
    background-color: #f7fafc;
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #e2e8f0; /* Gray border */
}

.link-container {
    display: flex;
    align-items: center;
    gap: 10px;
    position: relative;
}

.link-input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 14px;
    color: #2d3748;
    background-color: #f7fafc;
    transition: border-color 0.2s ease;
}

.link-input:focus {
    outline: none;
    border-color: #e53e3e; /* Red border on focus */
    box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.1); /* Light red shadow */
}

.link-input[readonly] {
    background-color: #f7fafc;
    cursor: default;
}

.copy-btn {
    background-color: #e53e3e; /* Red background */
    color: white;
    border: none;
    padding: 10px 16px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
}

.copy-btn:hover {
    background-color: #c0392b; /* Darker red on hover */
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.copy-btn:active {
    transform: translateY(0);
}

.copy-notification {
    position: absolute;
    top: -40px;
    right: 0;
    background-color: #f0fff4;
    color: #38a169;
    padding: 8px 12px;
    border-radius: 4px;
    font-size: 12px;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    border: 1px solid #9ae6b4;
}

.copy-notification.show {
    opacity: 1;
    visibility: visible;
}

/* Share Card */
.share-card h2 {
    font-size: 20px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.share-card h2 i {
    color: #e53e3e; /* Red icon */
}

.share-options {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.share-btn {
    background-color: #e53e3e; /* Red background */
    color: white;
    border: none;
    padding: 10px 16px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
    flex: 1;
    min-width: 120px;
    justify-content: center;
}

.share-btn:hover {
    background-color: #c0392b; /* Darker red on hover */
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.share-btn:active {
    transform: translateY(0);
}

.share-btn.whatsapp {
    background-color: #25d366;
}

.share-btn.whatsapp:hover {
    background-color: #20b058;
}

.share-btn.telegram {
    background-color: #0088cc;
}

.share-btn.telegram:hover {
    background-color: #006b9e;
}

.share-btn.facebook {
    background-color: #4267b2;
}

.share-btn.facebook:hover {
    background-color: #365899;
}

.share-btn.email {
    background-color: #e53e3e; /* Keep red for email */
}

.share-btn.email:hover {
    background-color: #c0392b; /* Darker red on hover */
}

/* Benefits Section */
.benefits {
    margin-top: 20px;
}

.benefits h2 {
    font-size: 20px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 15px;
}

.benefits-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.benefit-card {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    border: 1px solid #e2e8f0; /* Gray border */
    transition: all 0.3s ease;
    text-align: center;
}

.benefit-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

.benefit-card i {
    color: #e53e3e; /* Red icon */
    font-size: 32px;
    margin-bottom: 10px;
}

.benefit-card h3 {
    font-size: 18px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 8px;
}

.benefit-card p {
    font-size: 14px;
    color: #4a5568;
    line-height: 1.5;
}

/* Form Section (gray border) */
.form-section {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    border: 1px solid #e2e8f0; /* Gray border */
    transition: all 0.3s ease;
}

.form-section:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

/* Form Row */
.form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 20px;
}

.form-row .form-group {
    flex: 1;
    min-width: 250px;
}

/* Form Group */
.form-group {
    margin-bottom: 20px;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 8px;
}

.form-label i {
    color: #e53e3e; /* Red icon */
}

.form-required {
    color: #e53e3e; /* Red for required asterisk */
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 14px;
    color: #2d3748;
    background-color: #fff;
    transition: border-color 0.2s ease;
}

.form-control:focus {
    outline: none;
    border-color: #e53e3e; /* Red border on focus */
    box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.1); /* Light red shadow */
}

.form-control[readonly] {
    background-color: #f7fafc;
    cursor: not-allowed;
}

.form-control::placeholder {
    color: #a0aec0;
}

/* Form File Upload */
.form-file-upload {
    position: relative;
}

.form-file-input {
    position: absolute;
    left: -9999px;
}

.form-file-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 25px;
    border: 2px dashed #e53e3e; /* Red dashed border */
    border-radius: 8px;
    background-color: #fff8f8; /* Light red background */
    color: #e53e3e; /* Red text */
    cursor: pointer;
    transition: all 0.3s;
}

.form-file-label:hover {
    background-color: #ffe6e6;
    border-color: #c0392b; /* Darker red on hover */
}

.form-file-hint {
    margin-top: 8px;
    font-size: 12px;
    color: #a0aec0;
}

.file-preview-container {
    display: none;
    margin-top: 12px;
}

.file-preview {
    position: relative;
    display: inline-block;
    margin-right: 10px;
    margin-bottom: 10px;
    background: #f9f9f9;
    border-radius: 8px;
    padding: 10px;
    border: 1px solid #e2e8f0; /* Gray border */
}

.file-preview img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #e2e8f0; /* Gray border */
}

.file-info {
    margin-top: 8px;
    text-align: center;
}

.file-name {
    display: block;
    font-size: 12px;
    font-weight: 500;
    color: #2d3748;
    max-width: 100px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.file-size {
    display: block;
    font-size: 11px;
    color: #a0aec0;
    margin-top: 3px;
}

.remove-file-btn {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #e53e3e; /* Red background */
    color: white;
    border: none;
    border-radius: 50%;
    width: 22px;
    height: 22px;
    font-size: 10px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    transition: all 0.2s;
}

.remove-file-btn:hover {
    background: #c0392b; /* Darker red on hover */
    transform: scale(1.1);
}

/* Submit Button */
.btn-submit, .form-btn-submit {
    background-color: #e53e3e; /* Red background */
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 6px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s ease;
}

.btn-submit:hover, .form-btn-submit:hover {
    background-color: #c0392b; /* Darker red on hover */
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.btn-submit:active, .form-btn-submit:active {
    transform: translateY(0);
}

/* Alert Styling */
.alert {
    padding: 12px 15px;
    border-radius: 6px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    border: 1px solid #e2e8f0; /* Gray border */
}

.alert-success {
    background-color: #f0fff4;
    color: #38a169;
    border-color: #9ae6b4;
}

.alert-error {
    background-color: #fff5f5;
    color: #e53e3e;
    border-color: #fc8181;
}

.alert-warning {
    background-color: #fffaf0;
    color: #d69e2e;
    border-color: #faf089;
}

.alert i {
    font-size: 16px;
}

/* Support Box */
.support-box {
    background-color: #f9fafb;
    border-radius: 8px;
    padding: 12px 15px;
    margin: 15px 0;
    border: 1px solid #e2e8f0; /* Gray border */
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    color: #444;
}

.support-box i {
    color: #e53e3e; /* Red icon */
}

/* Withdrawal Table */
.withdrawal-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    border: 1px solid #e2e8f0; /* Gray border */
}

.withdrawal-table th,
.withdrawal-table td {
    padding: 12px 15px;
    text-align: left;
    font-size: 14px;
    border-bottom: 1px solid #e2e8f0;
}

.withdrawal-table th {
    background-color: #fff5f5; /* Light red background */
    color: #2d3748;
    font-weight: 600;
}

.withdrawal-table td {
    color: #2d3748;
}

.withdrawal-table .status-menunggu {
    background-color: #fffaf0;
    color: #d69e2e;
    border: 1px solid #faf089;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.withdrawal-table .status-selesai {
    background-color: #f0fff4;
    color: #38a169;
    border: 1px solid #9ae6b4;
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

/* Profile Preview Image */
.profile-preview img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #e53e3e; /* Red border */
}

/* Default Profile */
.default-profile {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background-color: #f8f9fa;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 3px solid #e2e8f0; /* Gray border */
}

.default-profile i {
    font-size: 70px;
    color: #a0aec0;
}

/* Earnings Card (gray border) */
.earnings-card {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    border: 1px solid #e2e8f0; /* Gray border */
}

.earnings-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

.earnings-card h4 {
    font-size: 18px;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 10px;
}

.earnings-card p {
    font-size: 24px;
    font-weight: 700;
    color: #38a169;
}

/* Form Note (gray border) */
.form-note {
    background-color: #fff8f8;
    border-radius: 4px;
    padding: 12px 15px;
    margin: 20px 0;
    font-size: 13px;
    color: #444;
    border: 1px solid #e2e8f0; /* Gray border */
}

.form-note i {
    color: #e53e3e; /* Red icon */
    margin-right: 8px;
}

/* Special Notes (gray border) */
.special-notes {
    background-color: #f9fafb;
    border-radius: 8px;
    padding: 12px;
    margin: 15px 0;
    border: 1px solid #e2e8f0; /* Gray border */
}

.notes-label {
    font-weight: 600;
    color: #4a5568;
    font-size: 14px;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.notes-label:before {
    content: "•";
    color: #e53e3e; /* Red bullet */
    font-size: 18px;
}

.notes-value {
    color: #2d3748;
    font-size: 14px;
    line-height: 1.5;
    padding-left: 12px;
}

/* Pickup Date/Time */
.pickup-date, .pickup-time {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #4a5568;
    font-size: 14px;
    background-color: #f7fafc;
    padding: 8px 12px;
    border-radius: 6px;
}

.pickup-date i, .pickup-time i {
    color: #e53e3e; /* Red icon */
}

/* Status Styles */
.order-status {
    padding: 8px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.order-status i {
    font-size: 14px;
}

.status-pending {
    background-color: #fffaf0;
    color: #d69e2e;
    border: 1px solid #faf089;
}

.status-confirmed {
    background-color: #f0fff4;
    color: #38a169;
    border: 1px solid #9ae6b4;
}

.status-in-progress {
    background-color: #ebf8ff;
    color: #3182ce;
    border: 1px solid #90cdf4;
}

.status-completed {
    background-color: #e6fffa;
    color: #319795;
    border: 1px solid #81e6d9;
}

.status-cancelled {
    background-color: #fff5f5;
    color: #e53e3e;
    border: 1px solid #fc8181;
}

.status-unknown {
    background-color: #f7fafc;
    color: #a0aec0;
    border: 1px solid #cbd5e0;
}

/* Welcome Section */
.orders-container.welcome-section {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    border: 1px solid #e2e8f0; /* Gray border */
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.welcome-title {
    font-size: 24px;
    font-weight: 700;
    color: #2d3748;
    text-align: left;
}

.welcome-subtitle {
    font-size: 16px;
    color: #4a5568;
    font-weight: 500;
    text-align: left;
}

.welcome-subtitle.status-aktif {
    color: #38a169;
}

/* Badges */
.badge-primary, .badge-success {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.badge-primary {
    background-color: #ebf4ff;
    color: #3182ce;
    border: 1px solid #c3dafe;
}

.badge-success {
    background-color: #f0fff4;
    color: #38a169;
    border: 1px solid #9ae6b4;
}

/* Section Title (for rekening/penarikan) */
.section-title {
    color: #2d3748;
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-title i {
    color: #e53e3e; /* Red icon */
}

/* Rekening Card (gray border) */
.rekening-card {
    background-color: #ffffff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    margin-bottom: 20px;
    border: 1px solid #e2e8f0; /* Gray border */
    transition: all 0.3s ease;
}

.rekening-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
}

/* Account Item */
.account-item {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #f0f0f0;
}

.account-item:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.account-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #fff5f5; /* Light red background */
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
}

.account-icon i {
    color: #e53e3e; /* Red icon */
    font-size: 20px;
}

.account-detail {
    flex: 1;
}

.account-label {
    font-size: 14px;
    font-weight: 500;
    color: #4a5568;
    margin-bottom: 5px;
}

.account-value {
    font-size: 16px;
    font-weight: 600;
    color: #2d3748;
}

/* Media Queries */
@media (max-width: 768px) {
    .content {
        padding: 15px;
    }

    .orders-container, .rekening-card, .form-section, .earnings-card, .order-card, .card {
        padding: 15px;
        margin-bottom: 16px;
    }

    .orders-container header h1, .section-title, .form-title {
        font-size: 20px;
    }

    .orders-container header p {
        font-size: 14px;
    }

    .dashboard {
        flex-direction: column;
    }

    .form-row {
        flex-direction: column;
        gap: 15px;
    }

    .form-control, .link-input {
        font-size: 13px;
        padding: 8px 10px;
    }

    .btn-submit, .form-btn-submit, .copy-btn, .share-btn, .accept-button {
        font-size: 14px;
        padding: 10px 18px;
    }

    .withdrawal-table th,
    .withdrawal-table td {
        padding: 10px;
        font-size: 13px;
    }

    .profile-preview img {
        width: 120px;
        height: 120px;
    }

    .default-profile {
        width: 120px;
        height: 120px;
    }

    .default-profile i {
        font-size: 60px;
    }

    .form-file-label {
        padding: 20px;
    }

    .order-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }

    .pickup-datetime {
        flex-direction: column;
        gap: 8px;
    }

    .info-row {
        flex-direction: column;
        gap: 4px;
    }

    .info-label {
        width: 100%;
    }

    .status-and-action {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }

    .order-status {
        align-self: flex-start;
        text-align: center;
    }

    .accept-button {
        width: 100%;
        justify-content: center;
    }

    .benefits-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .orders-container, .rekening-card, .form-section, .earnings-card, .order-card, .card {
        padding: 12px;
        margin-bottom: 12px;
    }

    .orders-container header h1, .section-title, .form-title {
        font-size: 18px;
    }

    .account-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }

    .account-icon {
        margin-right: 0;
        margin-bottom: 8px;
    }

    .withdrawal-table {
        display: block;
        overflow-x: auto;
    }

    .withdrawal-table th,
    .withdrawal-table td {
        font-size: 12px;
        padding: 8px;
    }

    .welcome-title {
        font-size: 18px;
    }

    .welcome-subtitle {
        font-size: 13px;
    }

    .stats-card .number {
        font-size: 28px;
    }

    .stats-card .label {
        font-size: 14px;
    }

    .info-card h2, .share-card h2, .benefits h2 {
        font-size: 18px;
    }

    .benefit-card h3 {
        font-size: 16px;
    }

    .benefit-card p {
        font-size: 13px;
    }
}
</style>
<div class="orders-container">
    <div class="form-title">
        <i class="fas fa-headset me-2"></i> Data Customer Service
    </div>
    <div class="orders-list">
        <?php if ($result_cs && mysqli_num_rows($result_cs) > 0) {
            $data_cs = mysqli_fetch_assoc($result_cs);
        ?>
            <div class="order-card">
                <div class="order-header">
                    <div class="order-id">Customer Service</div>
                </div>
                
                <div class="order-info-compact">
                    <div class="info-row">
                        <div class="info-label">
                            <i class="fab fa-whatsapp"></i>
                            <span>WhatsApp</span>
                        </div>
                        <div class="info-value">
                            <a href="https://wa.me/<?php echo $data_cs['telepon']; ?>" target="_blank">
                                <?php echo $data_cs['telepon']; ?>
                            </a>
                        </div>
                    </div>
                    
                    <?php if (!empty($data_cs['email'])): ?>
                        <div class="info-row">
                            <div class="info-label">
                                <i class="fas fa-envelope"></i>
                                <span>Email</span>
                            </div>
                            <div class="info-value">
                                <a href="mailto:<?php echo $data_cs['email']; ?>">
                                    <?php echo $data_cs['email']; ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($data_cs['alamat'])): ?>
                        <div class="info-row">
                            <div class="info-label">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Alamat</span>
                            </div>
                            <div class="info-value"><?php echo $data_cs['alamat']; ?></div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="status-and-action">
                    <a href="https://wa.me/<?php echo $data_cs['telepon']; ?>" target="_blank" class="accept-button whatsapp">
                        <i class="fab fa-whatsapp"></i> Hubungi CS
                    </a>
                </div>
            </div>
        <?php } else { ?>
            <div class="order-card">
                <div class="order-header">
                    <div class="order-id">Data tidak ditemukan</div>
                </div>
                <div class="order-location">
                    <div class="location-value">Data customer service tidak tersedia</div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>