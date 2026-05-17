<?php
$file = 'resources/views/journal.blade.php';
$content = file_get_contents($file);

// Replace hero button
$content = preg_replace(
    "/@click=\"openArticle\(\s*'\{\{ \\\$featuredPost->title \}\}',\s*'\{\{ \\\$featuredPost->category \}\}',\s*'\{\{ \\\$featuredPost->image \}\}',\s*'.*?'\s*\)\"/s",
    "@click=\"openArticle({{ json_encode(\$featuredPost->title) }}, {{ json_encode(\$featuredPost->category) }}, {{ json_encode(asset(\$featuredPost->image)) }}, {{ json_encode(\$featuredPost->content) }})\"",
    $content
);

// Replace Grid Cards
$indices = [0, 1, 2, 3];
foreach ($indices as $idx) {
    // Div click:
    $content = preg_replace(
        "/@click=\"openArticle\(\s*'.*?',\s*'.*?',\s*'\{\{ \\\$gridPosts\[$idx\]->image \}\}',\s*'.*?'\s*\)\"/s",
        "@click=\"openArticle({{ json_encode(\$gridPosts[$idx]->title) }}, {{ json_encode(\$gridPosts[$idx]->category) }}, {{ json_encode(asset(\$gridPosts[$idx]->image)) }}, {{ json_encode(\$gridPosts[$idx]->content) }})\"",
        $content
    );
    
    // H4 click:
    $content = preg_replace(
        "/@click=\"openArticle\('.*?',\s*'.*?',\s*'\{\{ \\\$gridPosts\[$idx\]->image \}\}',\s*'.*?'\)\"/",
        "@click=\"openArticle({{ json_encode(\$gridPosts[$idx]->title) }}, {{ json_encode(\$gridPosts[$idx]->category) }}, {{ json_encode(asset(\$gridPosts[$idx]->image)) }}, {{ json_encode(\$gridPosts[$idx]->content) }})\"",
        $content
    );
}

file_put_contents($file, $content);
echo "View updated!\n";
