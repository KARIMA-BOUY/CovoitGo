
<div class="form-container">
    <h2>Ajouter un trajet</h2>

    <form method="POST">
        <div class="form-group">
            <label>Ville de départ</label>
            <input type="text" name="departure_city" required>
        </div>

        <div class="form-group">
            <label>Ville d'arrivée</label>
            <input type="text" name="arrival_city" required>
        </div>

        <div class="form-group">
            <label>Date</label>
            <input type="date" name="trip_date" required>
        </div>

        <div class="form-group">
            <label>Heure</label>
            <input type="time" name="trip_time" required>
        </div>

        <div class="form-group">
            <label>Prix (DH)</label>
            <input type="number" name="price" min="1" required>
        </div>

        <div class="form-group">
            <label>Nombre de places</label>
            <input type="number" name="total_seats" min="1" required>
        </div>

        <button type="submit" name="add_trip" class="btn">
            Ajouter
        </button>
    </form>
</div>
