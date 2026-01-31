<!doctype html>
<html ⚡>
<head>
    <meta charset="utf-8">
    <title>{{ $article->title }}</title>
    <link rel="canonical" href="{{ route('frontend.show', $article->slug) }}">
    <meta name="viewport" content="width=device-width,minimum-scale=1,initial-scale=1">
    <style amp-boilerplate>body{-webkit-animation:-amp-start 8s steps(1,end) 0s 1 normal both;-moz-animation:-amp-start 8s steps(1,end) 0s 1 normal both;-ms-animation:-amp-start 8s steps(1,end) 0s 1 normal both;animation:-amp-start 8s steps(1,end) 0s 1 normal both}@-webkit-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-moz-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-ms-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@-o-keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}@keyframes -amp-start{from{visibility:hidden}to{visibility:visible}}</style><noscript><style amp-boilerplate>body{-webkit-animation:none;-moz-animation:none;-ms-animation:none;animation:none}</style></noscript>
    <script async src="https://cdn.ampproject.org/v0.js"></script>
    <script async custom-element="amp-social-share" src="https://cdn.ampproject.org/v0/amp-social-share-0.1.js"></script>

    <style amp-custom>
        body {
            font-family: 'Georgia', serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        h1 {
            font-size: 2.5em;
            margin-bottom: 0.5em;
        }
        .meta {
            font-size: 0.9em;
            color: #666;
            margin-bottom: 1.5em;
        }
        amp-img {
            max-width: 100%;
            height: auto;
            margin-bottom: 1.5em;
        }
        .content {
            font-size: 1.1em;
        }
        .share-buttons {
            margin-top: 2em;
        }
    </style>
    <link rel="amphtml" href="{{ route('frontend.show.amp', $article->slug) }}">
</head>
<body>
    <div class="container">
        <h1>{{ $article->title }}</h1>
        <div class="meta">
            By {{ $article->user->name }} in {{ $article->category->name }} on {{ $article->created_at->format('F j, Y') }}
        </div>

        @if($article->image_url)
            <amp-img src="{{ $article->image_url }}" width="800" height="400" layout="responsive"></amp-img>
        @endif

        <div class="content">
            {!! $article->content !!}
        </div>

        <div class="share-buttons">
            <amp-social-share type="twitter" width="45" height="33"></amp-social-share>
            <amp-social-share type="facebook" data-param-app_id="YOUR_FACEBOOK_APP_ID" width="45" height="33"></amp-social-share>
            <amp-social-share type="whatsapp" width="45" height="33"></amp-social-share>
        </div>
    </div>
</body>
</html>