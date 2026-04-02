<style>
    /* Styles pour le rapport MODÈLE 1 */
    .rapport-tresorerie {
        font-family: 'Courier New', 'Courier', monospace;
        max-width: 1200px;
        margin: 0 auto;
        background: white;
        padding: 20px;
        line-height: 1.4;
    }
    
    .rapport-header {
        text-align: center;
        margin-bottom: 25px;
        border-bottom: 3px solid #000;
        padding-bottom: 10px;
    }
    
    .rapport-header h1 {
        font-size: 24px;
        font-weight: bold;
        margin: 0 0 5px 0;
        letter-spacing: 2px;
    }
    
    .rapport-header h2 {
        font-size: 18px;
        font-weight: bold;
        margin: 0 0 3px 0;
    }
    
    .rapport-header .info {
        font-size: 14px;
        margin: 2px 0;
    }
    
    .section-title {
        font-size: 16px;
        font-weight: bold;
        margin: 20px 0 10px 0;
        border-bottom: 2px solid #000;
        padding-bottom: 3px;
        text-transform: uppercase;
    }
    
    .recap-block {
        border: 1px solid #000;
        margin: 15px 0;
    }
    
    .recap-header {
        background-color: #000;
        color: white;
        font-weight: bold;
        padding: 5px 10px;
        text-align: center;
        font-size: 14px;
        text-transform: uppercase;
    }
    
    .recap-row {
        display: flex;
        border-bottom: 1px dotted #000;
    }
    
    .recap-row:last-child {
        border-bottom: none;
    }
    
    .recap-label {
        width: 60%;
        padding: 5px 10px;
        font-weight: bold;
        background-color: #f5f5f5;
        font-size: 13px;
    }
    
    .recap-value {
        width: 40%;
        padding: 5px 10px;
        text-align: right;
        font-weight: bold;
        font-size: 13px;
    }
    
    .table-rapport {
        width: 100%;
        border-collapse: collapse;
        margin: 10px 0;
        font-size: 12px;
    }
    
    .table-rapport th {
        background-color: #000;
        color: white;
        padding: 6px 4px;
        text-align: center;
        font-weight: bold;
        border: 1px solid #000;
        text-transform: uppercase;
        font-size: 11px;
    }
    
    .table-rapport td {
        border: 1px solid #000;
        padding: 5px 4px;
        text-align: center;
    }
    
    .table-rapport td.text-end {
        text-align: right;
        padding-right: 8px;
    }
    
    .table-rapport td.text-start {
        text-align: left;
        padding-left: 8px;
    }
    
    .total-row {
        font-weight: bold;
        background-color: #e6f2ff;
    }
    
    .separator-dots {
        border-top: 1px dashed #666;
        margin: 15px 0;
    }
    
    .footer-rapport {
        margin-top: 30px;
        display: flex;
        justify-content: space-between;
    }
    
    .footer-left {
        width: 50%;
    }
    
    .footer-right {
        width: 50%;
        text-align: right;
    }
    
    .signature-line {
        border-top: 1px solid #000;
        margin-top: 30px;
        padding-top: 5px;
        font-size: 11px;
        font-style: italic;
    }
    
    .observations {
        border: 1px solid #000;
        padding: 10px;
        margin: 20px 0;
        min-height: 60px;
        font-size: 12px;
    }
    
    .separator-line {
        text-align: right;
        font-size: 12px;
        margin: 5px 0 20px 0;
        font-weight: bold;
    }
    
    /* 🔥 CORRECTION DU Z-INDEX POUR LE MODAL - À AJOUTER */
    .modal {
        z-index: 1060 !important;
    }

    .modal-backdrop {
        z-index: 1055 !important;
    }

    .modal-dialog {
        z-index: 1065 !important;
    }

    .modal-content {
        background-color: white !important;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2) !important;
    }

    .modal-backdrop.show {
        opacity: 0.5 !important;
    }

    body.modal-open {
        overflow: hidden !important;
        padding-right: 0 !important;
    }
    
    @media print {
        .rapport-tresorerie {
            padding: 0;
        }
        .no-print {
            display: none;
        }
    }
</style>