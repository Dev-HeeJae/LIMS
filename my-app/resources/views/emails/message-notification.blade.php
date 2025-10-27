<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>메시지 알림</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .content {
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }
        .project-info {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
        .message-content {
            background-color: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #007bff;
            margin: 15px 0;
        }
        .footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            font-size: 12px;
            color: #6c757d;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>새로운 메시지 알림</h2>
        <p>동물실험 관리 시스템에서 새로운 메시지를 받았습니다.</p>
    </div>

    <div class="content">
        <h3>메시지 내용</h3>
        <div class="message-content">
            <p><strong>제목:</strong> {{ $message->subject }}</p>
            <p><strong>발신자:</strong> {{ $message->sender->name }}</p>
            <p><strong>발신 시간:</strong> {{ $message->created_at->format('Y-m-d H:i:s') }}</p>
            <hr>
            <div style="white-space: pre-wrap;">{{ $message->content }}</div>
        </div>

        @if($message->files->count() > 0)
        <h4>첨부 파일</h4>
        <ul>
            @foreach($message->files as $file)
            <li>{{ $file->original_name }} ({{ $file->file_size_formatted }})</li>
            @endforeach
        </ul>
        @endif

        <div style="text-align: center; margin: 20px 0;">
            <a href="{{ url('/messages/' . $message->id) }}" class="btn">메시지 보기</a>
        </div>
    </div>

    <div class="footer">
        <p>이 이메일은 동물실험 관리 시스템에서 자동으로 발송되었습니다.</p>
        <p>문의사항이 있으시면 시스템 관리자에게 연락해 주세요.</p>
    </div>
</body>
</html>
