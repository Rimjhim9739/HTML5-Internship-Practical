
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel API Integration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 850px;
            margin: 40px auto;
            padding: 20px;
            background: #f4f6f9;
        }
        h1 { color: #e34f26; }
        form, .post {
            background: white;
            padding: 18px;
            margin: 15px 0;
            border-radius: 8px;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }
        button {
            padding: 10px 16px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 6px;
        }
        .delete { background: #dc2626; }
        .edit { background: #15803d; }
        #message { margin: 15px 0; }
    </style>
</head>
<body>

    <h1>Laravel REST API Integration</h1>
    <p>Frontend connected to Laravel API using JavaScript Fetch.</p>

    <h2 id="formHeading">Create a Post</h2>

    <form id="postForm">
        <input type="text" id="title" placeholder="Post title" required>
        <textarea id="body" placeholder="Post content" required></textarea>
        <button type="submit" id="submitButton">Create Post</button>
        <button type="button" id="cancelButton" hidden onclick="resetForm()">Cancel Edit</button>
    </form>

    <p id="message"></p>

    <h2>All Posts</h2>
    <div id="posts">Loading posts...</div>

    <script>
        const API_URL = '/api/posts';
        let editingId = null;

        async function loadPosts() {
            const container = document.getElementById('posts');

            try {
                const response = await fetch(API_URL, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) throw new Error('Unable to load posts');

                const result = await response.json();
                container.innerHTML = '';

                result.data.forEach(post => {
                    const item = document.createElement('div');
                    item.className = 'post';

                    const title = document.createElement('h3');
                    title.textContent = post.title;

                    const content = document.createElement('p');
                    content.textContent = post.body;

                    const editButton = document.createElement('button');
                    editButton.textContent = 'Edit';
                    editButton.className = 'edit';
                    editButton.onclick = () => editPost(post);

                    const deleteButton = document.createElement('button');
                    deleteButton.textContent = 'Delete';
                    deleteButton.className = 'delete';
                    deleteButton.onclick = () => deletePost(post.id);

                    item.append(title, content, editButton, deleteButton);
                    container.appendChild(item);
                });

                if (result.data.length === 0) {
                    container.textContent = 'No posts available.';
                }
            } catch (error) {
                container.textContent = error.message;
            }
        }

        function editPost(post) {
            editingId = post.id;
            document.getElementById('title').value = post.title;
            document.getElementById('body').value = post.body;
            document.getElementById('formHeading').textContent = 'Edit Post';
            document.getElementById('submitButton').textContent = 'Update Post';
            document.getElementById('cancelButton').hidden = false;
            document.getElementById('message').textContent = '';
            window.scrollTo(0, 0);
        }

        function resetForm() {
            editingId = null;
            document.getElementById('postForm').reset();
            document.getElementById('formHeading').textContent = 'Create a Post';
            document.getElementById('submitButton').textContent = 'Create Post';
            document.getElementById('cancelButton').hidden = true;
        }

        document.getElementById('postForm').addEventListener('submit', async (event) => {
            event.preventDefault();

            const message = document.getElementById('message');
            const isEditing = editingId !== null;

            try {
                const response = await fetch(
                    isEditing ? `${API_URL}/${editingId}` : API_URL,
                    {
                        method: isEditing ? 'PUT' : 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            title: document.getElementById('title').value,
                            body: document.getElementById('body').value
                        })
                    }
                );

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Request failed');
                }

                message.textContent = isEditing
                    ? 'Post updated successfully!'
                    : 'Post created successfully!';

                resetForm();
                loadPosts();
            } catch (error) {
                message.textContent = error.message;
            }
        });

        async function deletePost(id) {
            try {
                const response = await fetch(`${API_URL}/${id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) throw new Error('Post deletion failed');

                document.getElementById('message').textContent =
                    'Post deleted successfully!';

                loadPosts();
            } catch (error) {
                document.getElementById('message').textContent = error.message;
            }
        }

        loadPosts();
    </script>

</body>
</html>
