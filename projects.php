<div class="card">
    <img src="https://via.placeholder.com/300x200" alt="Image" class="card-img">
    <div class="card-content">
        <h3>Card Title</h3>
        <p>This is a description of the card. You can add more text here.</p>
        <button class="card-btn">Learn More</button>
    </div>
</div>

<style>
    .card {
        width: 300px;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
    }

    .card-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .card-content {
        padding: 20px;
        text-align: center;
    }

    .card-content h3 {
        margin: 0 0 10px;
        font-size: 1.5rem;
        color: #333;
    }

    .card-content p {
        font-size: 1rem;
        color: #666;
        margin-bottom: 20px;
    }

    .card-btn {
        background-color: #007bff;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 1rem;
        transition: background-color 0.3s ease;
    }

    .card-btn:hover {
        background-color: #0056b3;
    }
</style>