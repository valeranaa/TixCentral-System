<?php
require_once __DIR__ . '/../../draft2/config.php';

$result = $mysqli->query("SELECT * FROM movies ORDER BY id DESC");
?>

<h1 class="form-title">MANAGE MOVIES</h1>

<div class="movies-grid" id="moviesGrid">
    <?php
    if ($result && $result->num_rows > 0):
        while($m = $result->fetch_assoc()): ?>
            <div class="movie-card">
                <div class="movie-poster">
                    <img src="../draft2/<?= $m['poster_path'] ?>" 
                         alt="<?= htmlspecialchars($m['title']) ?>" 
                         onerror="this.src='img/dandadann.jpg'" />
                </div>
                <h3 class="movie-title"><?= htmlspecialchars(strtoupper($m['title'])) ?></h3>
                
                <button class="edit-movie-btn" 
                        data-movie-id="<?= $m['id'] ?>" 
                        data-movie-json='<?= htmlspecialchars(json_encode($m), ENT_QUOTES, 'UTF-8') ?>'>
                    EDIT MOVIE
                </button>
            </div>
        <?php endwhile;
    endif; ?>

    <div class="movie-card add-movie" id="addMovieBtnCard">
    <div class="movie-poster add-poster"><span class="plus-icon">+</span></div>
    <h3 class="movie-title">ADD MOVIE</h3>
</div>
</div>