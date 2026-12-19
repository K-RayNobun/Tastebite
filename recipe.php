<?php
require_once 'includes/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$recipe = $db->getRecipeById($id);

if (!$recipe) {
    $recipe = $db->getRecipeById(1);
}

$page_title = "Tastebite | " . h($recipe['title']);
$extra_css = ['assets/css/pages/recipe.css'];

include 'includes/head.php';
include 'includes/header.php';
?>

<main class="recipe-main">
    <!-- Breadcrumbs / Top Stats -->
    <div class="recipe-top-actions">
        <div class="made-this">
            <i class="fa-solid fa-arrow-trend-up"></i>
            <span><strong>85%</strong> would make this again</span>
        </div>
        <?php $is_saved = $db->isRecipeSaved($_SESSION['user_id'] ?? 0, $recipe['id']); ?>
        <div class="action-buttons">
            <button aria-label="Share recipe" id="share-recipe" data-id="<?php echo $recipe['id']; ?>"><i class="fa-solid fa-arrow-up-from-bracket" aria-hidden="true"></i></button>
            <button aria-label="Save recipe to bookmarks" id="save-recipe" data-id="<?php echo $recipe['id']; ?>"><i class="<?php echo $is_saved ? 'fa-solid' : 'fa-regular'; ?> fa-bookmark" aria-hidden="true"></i></button>
            <button aria-label="Print recipe" id="print-recipe" data-id="<?php echo $recipe['id']; ?>"><i class="fa-solid fa-print" aria-hidden="true"></i></button>
        </div>
    </div>

    <h1 class="recipe-title"><?php echo h($recipe['title']); ?></h1>

    <div class="recipe-meta">
        <?php if (!empty($recipe['prep_time']) || !empty($recipe['cook_time'])): ?>
        <div class="meta-item time">
            <i class="fa-regular fa-clock"></i>
            <span><?php
                $prep = $recipe['prep_time'] ?? '';
                $cook = ($recipe['cook_time'] ?? '');
                if ($cook === '0 min') $cook = '';
                echo h(trim($prep . ($cook ? ' + ' . $cook : '')) ?: '30 min');
            ?></span>
        </div>
        <?php if (!empty($recipe['servings'])): ?>
        <div class="meta-item servings">
            <i class="fa-solid fa-utensils"></i>
            <span><?php echo (int)$recipe['servings']; ?> servings</span>
        </div>
        <?php endif; ?>
        <?php endif; ?>
        <div class="meta-item author">
            <img src="<?php echo ($recipe['author_avatar'] ?? '') ?: 'https://randomuser.me/api/portraits/lego/1.jpg'; ?>" alt="<?php echo h($recipe['author'] ?? 'Tastebite Chef'); ?>">
            <span><?php echo h($recipe['author']); ?></span>
        </div>
        <div class="meta-item date">
            <i class="fa-regular fa-calendar"></i>
            <span>Yesterday</span>
        </div>
        <div class="meta-item comments-count">
            <i class="fa-regular fa-message"></i>
            <span><?php echo (int)($recipe['comments_count'] ?? 0); ?></span>
        </div>
        <div class="meta-item stars">
            <?php for($i=0; $i<$recipe['rating']; $i++): ?>
                <i class="fa-solid fa-star"></i>
            <?php endfor; ?>
        </div>
    </div>

    <p class="recipe-description">
        <?php echo h($recipe['description'] ?? 'One thing I learned living in the Canarsie section of Brooklyn, NY was how to cook a good Italian meal. Here is a recipe I created after having this dish in a restaurant. Enjoy!'); ?>
    </p>

    <div class="video-container">
        <img src="<?php echo get_recipe_image($recipe['image']); ?>" alt="<?php echo h($recipe['title']); ?>">
        <button class="play-btn"><i class="fa-solid fa-play"></i></button>
    </div>

    <div class="recipe-details-bar">
        <div class="detail-box">
            <span class="label">PREP TIME</span>
            <span class="value"><?php echo h(strtoupper($recipe['prep_time'] ?? '15 MIN')); ?></span>
        </div>
        <div class="detail-box">
            <span class="label"><?php echo ($recipe['cook_time'] ?? '') === '0 min' ? 'TOTAL TIME' : 'COOK TIME'; ?></span>
            <span class="value"><?php
                $cook = $recipe['cook_time'] ?? '45 MIN';
                if ($cook === '0 min') {
                    $prep = $recipe['prep_time'] ?? '15 min';
                    $cook = strtoupper($prep);
                }
                echo h(strtoupper($cook));
            ?></span>
        </div>
        <div class="detail-box">
            <span class="label">SERVINGS</span>
            <span class="value"><?php echo (int)($recipe['servings'] ?? 4); ?> PEOPLE <i class="fa-solid fa-user-group"></i></span>
        </div>
        <button class="print-btn" id="print-recipe-alt"><i class="fa-solid fa-print"></i></button>
    </div>

    <div class="recipe-content-grid">
        <!-- Ingredients Section -->
        <div class="ingredients-section">
            <h2>Ingredients</h2>
            <ul class="ingredient-list">
                <?php if (isset($recipe['ingredients']) && !empty($recipe['ingredients'])): ?>
                    <?php foreach ($recipe['ingredients'] as $ing): ?>
                        <li><label><input type="checkbox" class="ing-check"><span class="custom-check"></span> <?php echo h(trim(($ing['amount'] ?? '') . ' ' . ($ing['unit'] ?? ''))); ?> <?php echo h($ing['name']); ?></label></li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li><label><input type="checkbox" class="ing-check"><span class="custom-check"></span> See full ingredient list on the recipe card</label></li>
                <?php endif; ?>
            </ul>
        </div>

        <!-- Instructions Section -->
        <div class="instructions-section">
            <h2>Instructions</h2>
            <ol class="instruction-list">
                <?php if (isset($recipe['instructions']) && !empty($recipe['instructions'])): ?>
                    <?php foreach ($recipe['instructions'] as $idx => $step): ?>
                        <li>
                            <span class="step-num"><?php echo $idx + 1; ?></span>
                            <p><?php echo h($step); ?></p>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>
                        <span class="step-num">1</span>
                        <p>Full step-by-step instructions are being written by our chefs — check back soon!</p>
                    </li>
                <?php endif; ?>
            </ol>
        </div>
    </div>
</main>

<div class="already-made-section container">
    <h2>Already made this?</h2>
    <button class="feedback-btn" id="share-feedback">Share your feedback</button>
    <div class="divider"></div>
</div>

<div class="comments-section container">
    <h2>Comments <span id="comment-count">(0)</span></h2>
    <p style="color: var(--gray-text); margin: 2rem 0;">No comments yet. Be the first to share your thoughts!</p>
</div>

<?php 
include 'includes/feedback-modal.php';
include 'includes/newsletter.php';
include 'includes/footer.php';
include 'includes/foot.php';
?>
