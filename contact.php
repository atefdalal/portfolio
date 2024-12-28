<section id="contact" class="contact-section">
    <h2 class="contact-title">Contactez-moi</h2>
    <form action="contact.php" method="POST" class="contact-form">
        <div class="form-group">
            <input type="text" id="name" name="name" placeholder=" " required>
            <label for="name">Nom</label>
            <div class="input-highlight"></div>

        </div>

        <div class="form-group">
            <input type="email" id="email" name="email" placeholder=" " required>
            <label for="email">Email</label>
            <div class="input-highlight"></div>

        </div>

        <div class="form-group">
            <textarea id="message" name="message" rows="5" placeholder=" " required></textarea>
            <label for="message">Message</label>
            <div class="input-highlight"></div>

        </div>

        <button type="submit" class="contact-button">Envoyer</button>
    </form>
</section>

<style>
    .contact-title {
        font-size: 24px;
        margin-bottom: 20px;
        color: #333;
        font-weight: bold;
    }

    .contact-form {
        display: flex;
        flex-direction: column;
        gap: 30px;
        width: 70vw;
        max-width: 766px;
        margin: 0 auto;
    }

    .form-group {
        position: relative;
    }

    input,
    textarea {
        width: 100%;
        padding: 12px 16px;
        font-size: 16px;
        border-radius: 5px;
        border: 1px solid #ccc;
        background-color: #f9f9f9;
        outline: none;
        transition: border 0.3s, box-shadow 0.3s;
    }

    input:focus,
    textarea:focus {
        border-color: #2196f3;
        box-shadow: 0 0 8px rgba(33, 150, 243, 0.3);
    }

    label {
        position: absolute;
        left: 16px;
        top: 12px;
        font-size: 16px;
        color: #999;
        pointer-events: none;
        background-color: #f9f9f9;
        padding: 0 5px;
        transition: all 0.3s ease;
    }

    input:focus+label,
    textarea:focus+label,
    input:not(:placeholder-shown)+label,
    textarea:not(:placeholder-shown)+label {
        top: -10px;
        left: 12px;
        font-size: 15px;
        border-radius: 5px;
        color: #2196f3;
        background-color: white;
    }

    .input-highlight {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, #00d4ff, #1f4068);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.4s;
    }

    input:focus~.input-highlight,
    textarea:focus~.input-highlight {
        transform: scaleX(1);
    }

    textarea {
        resize: none;
        height: 150px;
    }

    .contact-button {
        padding: 10px 20px;
        font-size: 14px;
        font-weight: bold;
        color: #fff;
        background: #2196f3;
        border: none;
        border-radius: 15px;
        cursor: pointer;
        background: linear-gradient(135deg, #00d4ff, #162447);
        transition: transform 0.6s, box-shadow 0.1s;
        width: 200px;
        margin: 5px auto 0;
        display: block;
    }

    .contact-button:hover {
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(33, 150, 243, 0.3);
    }

    .contact-button:active {
        transform: scale(0.95);
    }

    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .contact-title {
            font-size: 20px;
        }

        .contact-button {
            font-size: 14px;
        }
    }
</style>