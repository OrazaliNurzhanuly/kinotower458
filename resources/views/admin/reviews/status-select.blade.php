<div class="col-md-3 mb-2">
    <label for="status" class="mb-1">Статус</label>
    <select id="status" name="status" class="form-control">
        <option value="">Любой</option>
        <option value="pending" @selected(($filters['status'] ?? null) === 'pending')>На модерации</option>
        <option value="approved" @selected(($filters['status'] ?? null) === 'approved')>Одобренные</option>
    </select>
</div>
