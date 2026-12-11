<div class="contact-form">
    <label for="title">Task Title</label>
    <input type="text" id="title" name="title"
        value="{{ old('title', $task->title ?? '') }}"
        placeholder="Enter task title" required>

    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4">{{ old('description', $task->description ?? '') }}</textarea>

    <label for="status">Status</label>
    <select id="status" name="status" required>
        <option value="pending" @selected(old('status', $task->status ?? 'pending') === 'pending')>Pending</option>
        <option value="in_progress" @selected(old('status', $task->status ?? 'pending') === 'in_progress')>In Progress</option>
        <option value="completed" @selected(old('status', $task->status ?? 'pending') === 'completed')>Completed</option>
    </select>

    <label for="due_date">Due Date</label>
    <input type="date" id="due_date" name="due_date"
        value="{{ old('due_date', isset($task) && $task->due_date ? $task->due_date->format('Y-m-d') : '') }}">

    <label for="category_id">Category (Optional)</label>
    <select id="category_id" name="category_id">
        <option value="">No Category</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                @selected((string) old('category_id', $task->category_id ?? '') === (string) $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <button type="submit" class="btn">{{ $buttonText }}</button>
</div>
