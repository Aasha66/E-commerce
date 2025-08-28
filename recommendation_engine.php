<?php
// recommendation_engine.php
include('connect.php');

function getKeywords($name) {
    // Convert to lowercase and remove any non-alphanumeric characters
    $name = preg_replace("/[^a-z0-9 ]/", "", strtolower($name));
    // Split into words
    $words = explode(" ", $name);
    // Remove common words (you can expand this list)
    $common_words = array("the", "a", "an", "and", "or", "but", "in", "on", "at", "to", "for", "of");
    return array_diff($words, $common_words);
}

function calculateNameSimilarity($name1, $name2) {
    $keywords1 = getKeywords($name1);
    $keywords2 = getKeywords($name2);
    $intersection = array_intersect($keywords1, $keywords2);
    return count($intersection) > 0 ? 1 : 0;  // Return 1 if there's any keyword match, 0 otherwise
}


function getRecommendedProducts($conn, $category, $name, $id, $price, $limit = 5) {
    $query = "SELECT id, name, category, price, image FROM products WHERE id != ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }

    $similarities = [];
    foreach ($products as $product) {
        $nameSimilarity = calculateNameSimilarity($name, $product['name']);
        $priceSimilarity = 1 - (abs($price - $product['price']) / max($price, $product['price']));
        
        // Combine name and price similarity
        $similarity = 0.7 * $nameSimilarity + 0.3 * $priceSimilarity;
        
        $similarities[$product['id']] = $similarity;
    }

    arsort($similarities);

    $top_ids = array_slice($similarities, 0, $limit, true);

    $recommendedProducts = [];


    foreach ($top_ids as $id => $similarity) {
        $product = $products[array_search($id, array_column($products, 'id'))];
        $product['similarity'] = round($similarity * 100, 2); // Convert to percentage
        $recommendedProducts[] = $product;
    }

    return $recommendedProducts;

}?>