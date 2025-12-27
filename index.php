<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Movie Archive Form</title>
        <link rel="stylesheet" href="assets/styles.css" />
</head>
<body>
        <?php
            $status = $_GET['status'] ?? '';
            $msg    = isset($_GET['msg']) ? htmlspecialchars($_GET['msg'], ENT_QUOTES, 'UTF-8') : '';
            if ($status === 'success' && $msg) {
                    echo '<div class="alert success">' . $msg . '</div>';    
            } elseif ($status === 'error' && $msg) {
                    echo '<div class="alert error">' . $msg . '</div>';    
            }
        ?>

        <main class="page">
            <section class="card">
                <header class="card-header">
                    <h1 class="title">Add Movie Details</h1>
                    <p class="subtitle">Store your favorite films in a sleek archive</p>
                </header>

                <form class="form" method="POST" action="store.php" novalidate>
                    <div class="field">
                        <label for="movie_name">Movie Name</label>
                        <input id="movie_name" name="movie_name" type="text" placeholder="e.g., Inception" required />
                    </div>

                    <div class="field">
                        <label for="movie_type">Type</label>
                        <select id="movie_type" name="movie_type" required>
                                <option value="">Select Type</option>
                                <option>Action</option>
                                <option>Drama</option>
                                <option>Comedy</option>
                                <option>Horror</option>
                                <option>Sci-Fi</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="release_date">Release Date</label>
                        <input id="release_date" name="release_date" type="date" required />
                    </div>

                    <div class="field">
                        <label for="producer_name">Producer</label>
                        <input id="producer_name" name="producer_name" type="text" placeholder="e.g., Emma Thomas" required />
                    </div>

                    <div class="field">
                        <label for="rating">Rotten Tomato Rating</label>
                        <input id="rating" name="rating" type="number" step="0.1" min="0" max="10" placeholder="0 – 10" required />
                        <small class="hint">Use a value between 0 and 10</small>
                    </div>

                    <button class="btn" type="submit">Save Movie</button>
                </form>
            </section>
        </main>
    </body>
</html>
