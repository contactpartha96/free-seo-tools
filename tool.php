<?php
$categories = include __DIR__.'/data/tools.php';

// Flatten tools to map slug => info
$map = [];
foreach($categories as $cat){
    foreach($cat['tools'] as $slug=>$name){
        $map[$slug] = [
            'slug'=>$slug,
            'name'=>$name,
            'category'=>$cat['title']
        ];
    }
}

$slug = isset($_GET['tool']) ? $_GET['tool'] : null;
if(!$slug || !isset($map[$slug])){
    header('Location: /tools.php'); exit;
}
$tool = $map[$slug];
include __DIR__.'/includes/header.php';

// Small helper: sanitize input
function s($v){ return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

// Implement lightweight server-side tool handlers suitable for shared hosting.
// We provide two working demos out-of-the-box:
// 1) youtube-title-extractor  -> fetches video title via YouTube oEmbed
// 2) youtube-thumbnail-downloader -> shows thumbnail links for given YouTube URL or ID

$output = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    if($slug === 'youtube-title-extractor'){
        $url = trim($_POST['video_url'] ?? '');
        if($url){
            // Normalize video URL to full YouTube watch URL if user provided ID
            $videoId = null;
            // Try extract ID from common formats
            if(preg_match('/(?:v=|\/)([0-9A-Za-z_-]{11})/', $url, $m)){
                $videoId = $m[1];
            } elseif(preg_match('/^[0-9A-Za-z_-]{11}$/', $url)){
                $videoId = $url;
            }
            if($videoId){
                $oembed = @file_get_contents('https://www.youtube.com/oembed?url=' . urlencode('https://www.youtube.com/watch?v='.$videoId) . '&format=json');
                if($oembed){
                    $data = json_decode($oembed, true);
                    if(isset($data['title'])){
                        $output = '<div class="card"><h4>Video Title</h4><p>' . s($data['title']) . '</p></div>';
                    } else {
                        $output = '<div class="card"><p class="muted">Could not retrieve title via oEmbed.</p></div>';
                    }
                } else {
                    $output = '<div class="card"><p class="muted">Failed to fetch data. Your hosting may block outgoing requests or YouTube rate-limited the request.</p></div>';
                }
            } else {
                $output = '<div class="card"><p class="muted">Please enter a valid YouTube URL or video ID.</p></div>';
            }
        }
    }

    if($slug === 'youtube-thumbnail-downloader'){
        $url = trim($_POST['video_url'] ?? '');
        if($url){
            if(preg_match('/(?:v=|\/)([0-9A-Za-z_-]{11})/', $url, $m)){
                $videoId = $m[1];
            } elseif(preg_match('/^[0-9A-Za-z_-]{11}$/', $url)){
                $videoId = $url;
            } else {
                $videoId = null;
            }
            if($videoId){
                // Provide common thumbnail sizes
                $thumbs = [
                    'Default' => "https://img.youtube.com/vi/{$videoId}/default.jpg",
                    'Medium' => "https://img.youtube.com/vi/{$videoId}/mqdefault.jpg",
                    'High'   => "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg",
                    'Standard' => "https://img.youtube.com/vi/{$videoId}/sddefault.jpg",
                    'Max'    => "https://img.youtube.com/vi/{$videoId}/maxresdefault.jpg",
                ];
                $list = '<div class="card"><h4>Thumbnail Links</h4><ul style="list-style:none;padding:0;margin:0">';
                foreach($thumbs as $k=>$v){
                    $list .= '<li style="margin-bottom:10px"><img src="'.s($v).'" alt="'.s($k).'" style="max-width:180px;border-radius:8px;display:block;margin-bottom:6px">';
                    $list .= '<a class="btn use" href="'.s($v).'" download>Download '.$k.'</a> <a style="margin-left:8px; color:var(--muted)" href="'.s($v).'" target="_blank">Open</a></li>';
                }
                $list .= '</ul></div>';
                $output = $list;
            } else {
                $output = '<div class="card"><p class="muted">Please enter a valid YouTube URL or video ID.</p></div>';
            }
        }
    }
}

function generateArticle($toolName){
    // Same as before: dynamic ~500-word article
    $template = "{TOOL_NAME} is a powerful and free online utility designed to help website owners, creators, and SEO professionals improve their workflow and results. In this article we explain what {TOOL_NAME} does, how to use it correctly, practical use-cases, and best practices to get the most out of it.

The primary goal of {TOOL_NAME} is to provide a fast, reliable, and easy-to-understand output so users can make immediate changes and track improvements. Whether you are auditing a page, optimizing a YouTube asset, or analyzing keywords, {TOOL_NAME} reduces manual work and increases accuracy. The tool is built with performance in mind and returns actionable output quickly.

How to use {TOOL_NAME}: start by entering the required information — for example a URL, a video ID, keywords, or a piece of content. Click the \"Use\" button to run the analysis or conversion. Results are displayed instantly with clear labels and export options when applicable. For site owners, {TOOL_NAME} can be used as part of a weekly or monthly audit to detect issues and opportunities.

Practical use cases: marketers and content creators often rely on {TOOL_NAME} to save time. Web developers use it to precheck meta tags and page speed issues before deploying changes. SEO specialists can combine results from {TOOL_NAME} with other analytics to prioritize fixes and content updates. {TOOL_NAME} is also useful for educators teaching on-page SEO, as it demonstrates real-world examples in an interactive manner.

Best practices: verify inputs are correct (e.g. accurate URLs, properly formatted video IDs), use the results to create a prioritized action list, and track the impact of changes over time. Combine {TOOL_NAME} results with analytics and A/B testing to measure real-world gains. Maintain a routine of re-checking important pages after updates.

Security & privacy: we do not store personal credentials. Always review any output before applying it to live sites. For larger or automated workflows, consider integrating APIs or exporting data in CSV format where available.

Summary: {TOOL_NAME} empowers users to analyze and improve web assets quickly and efficiently. Use it regularly, apply findings in prioritized steps, and measure the outcome to grow organic traffic and engagement.";

    $article = str_replace('{TOOL_NAME}', $toolName, $template);
    $wordCount = str_word_count($article);
    if($wordCount < 480){
        $extra = "

Use {TOOL_NAME} daily to keep your SEO pipeline fast and predictable. ";
        while(str_word_count($article) < 500){
            $article .= str_replace('{TOOL_NAME}', $toolName, $extra);
        }
    }
    return $article;
}

$article = generateArticle($tool['name']);
?>

<section class="container tool-page">
  <div class="tool-header">
    <h1><?=s($tool['name'])?></h1>
    <p class="muted">Category: <?=s($tool['category'])?></p>
    <a class="btn primary big">Try <?=s($tool['name'])?></a>
  </div>

  <div class="tool-body grid">
    <div class="left">
      <div class="tool-ui card">
        <h3>Interactive Tool Area</h3>
        <p>Use the form below to run this tool. The handlers are lightweight and built to run on shared hosting (Hostinger / LAMP).</p>

        <?php if($slug === 'youtube-title-extractor'): ?>
        <form method="post">
          <label for="video_url">YouTube URL or Video ID</label>
          <input id="video_url" name="video_url" placeholder="https://www.youtube.com/watch?v=... or VIDEO_ID" style="width:100%; padding:10px; margin-top:8px; border-radius:8px; border:1px solid #e6eef0">
          <div style="margin-top:12px"><button class="btn use" type="submit">Extract Title</button></div>
        </form>
        <?php elseif($slug === 'youtube-thumbnail-downloader'): ?>
        <form method="post">
          <label for="video_url">YouTube URL or Video ID</label>
          <input id="video_url" name="video_url" placeholder="https://www.youtube.com/watch?v=... or VIDEO_ID" style="width:100%; padding:10px; margin-top:8px; border-radius:8px; border:1px solid #e6eef0">
          <div style="margin-top:12px"><button class="btn use" type="submit">Get Thumbnails</button></div>
        </form>
        <?php else: ?>
        <p class="muted">This tool area is a placeholder. Implement specific tool logic or split into dedicated tool scripts under <code>tools/</code> for advanced tools.</p>
        <?php endif; ?>

        <div style="margin-top:14px"><?= $output ?></div>

        <div style="margin-top:18px" class="adsense-placeholder">[AdSense unit placeholder — tool page header]</div>
      </div>

      <article class="card seo-article">
        <h2>About <?=s($tool['name'])?></h2>
        <p><?=nl2br(s($article))?></p>
      </article>

      <div class="related card">
        <h4>Related Tools</h4>
        <ul>
            <?php $i=0; foreach($map as $s => $t){ if($s!==$slug) echo '<li><a href="/tool.php?tool='.urlencode($s).'">'.s($t["name"]).'</a></li>'; if(++$i>6) break;} ?>
        </ul>
      </div>
    </div>

    <aside class="right">
      <div class="card">
        <h4>Tool Details</h4>
        <p>Tool: <?=s($tool['name'])?></p>
        <p>Category: <?=s($tool['category'])?></p>
      </div>

      <div class="card ads">
        <h4>Advertisement</h4>
        <div class="adsense-placeholder">[AdSense sidebar unit]</div>
      </div>

      <div class="card">
        <h4>Contact</h4>
        <p>For support: <a href="mailto:placeholder@gmail.com">placeholder@gmail.com</a></p>
      </div>
    </aside>
  </div>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>
