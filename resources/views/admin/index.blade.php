<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - FashionablyLate</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/common.css">
    <link rel="stylesheet" href="/css/index.css">

</head>

<body>
    <header>
        FashionablyLate
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="header-btn">
                logout
            </button>
        </form>
    </header>

    <div class="center-wrap">

    <h2>Admin</h2>

    <div class="search-container">
        <form action="{{ route('admin.search') }}" method="GET">
            <input type="text" name="keyword" placeholder="名前やメールアドレスを入力してください">

            <select name="gender">
                <option value="">性別</option>
                <option value="1">男性</option>
                <option value="2">女性</option>
                <option value="3">その他</option>
            </select>

            <select name="type">
                <option value="">お問い合わせの種類</option>
                <option value="商品のお届けについて">商品のお届けについて</option>
                <option value="商品の交換について">商品の交換について</option>
                <option value="商品トラブル">商品トラブル</option>
                <option value="ショップへのお問い合わせ">ショップへのお問い合わせ</option>
                <option value="その他">その他</option>
            </select>

            <input type="date" name="date">
            <button type="submit" class="btn-main">検索</button>
            <button type="button" class="btn-sub" onclick="window.location.href='/admin';">リセット</button>
        </form>
    </div>
    
    <div class="bottom-bar">
        <button class="btn-sub export-btn"
           onclick="window.location.href='{{ route('admin.export') }}'">
           エクスポート
        </button>
        
        <div class="pagination">
            {{ $contacts->links() }}
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>お名前</th>
                    <th>性別</th>
                    <th>メールアドレス</th>
                    <th>お問い合わせの種類</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($contacts as $contact)
                    <tr>
                        <td>{{ $contact->full_name }}</td>
                        <td>{{ $contact->gender_text }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->category->contact ?? '-' }}</td>
                        <td>
                            <button 
                            class="detail-btn"
                            data-id="{{ $contact->id }}"
                            data-name="{{ $contact->full_name }}"
                            data-gender="{{ $contact->gender_text }}"
                            data-email="{{ $contact->email }}"
                            data-tel="{{ $contact->tel }}"
                            data-address="{{ $contact->address }}"
                            data-building="{{ $contact->building }}"
                            data-category="{{ $contact->category->contact ?? '-' }}"
                            data-detail="{{ $contact->detail }}"
                             >
                             詳細
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
     <!-- ===== モーダル背景 ===== -->
     <div id="detailModal" class="modal-overlay" style="display:none;">
        <div class="modal-content">
            <button class="modal-close-btn-x" id="modalCloseBtnX">x</button>
            
            <div class="modal-row"><strong>お名前</strong><span id="modalName"></span></div>
            <div class="modal-row"><strong>性別</strong><span id="modalGender"></span></div>
            <div class="modal-row"><strong>メールアドレス</strong><span id="modalEmail"></span></div>
            <div class="modal-row"><strong>電話番号</strong><span id="modalTel"></span></div>
            <div class="modal-row"><strong>住所</strong><span id="modalAddress"></span></div>
            <div class="modal-row"><strong>建物名</strong><span id="modalBuilding"></span></div>
            <div class="modal-row"><strong>お問い合わせの種類</strong><span id="modalCategory">
            </span></div><div class="modal-row"><strong>お問い合わせ内容</strong><span id="modalDetail"></span></div>
            

            <form id="deleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit" class="delete-btn">削除</button>
            </form>
        </div>
    </div>

     <script>
      document.addEventListener("DOMContentLoaded", function () {
        const detailButtons = document.querySelectorAll(".detail-btn");
        const modal = document.getElementById("detailModal");
        const closeX = document.getElementById("modalCloseBtnX");
        
        detailButtons.forEach(btn => {
            btn.addEventListener("click", function () {
                document.getElementById("modalName").textContent = this.dataset.name;
                document.getElementById("modalGender").textContent = this.dataset.gender;
                document.getElementById("modalEmail").textContent = this.dataset.email;
                document.getElementById("modalTel").textContent = this.dataset.tel;
                document.getElementById("modalAddress").textContent = this.dataset.address;
                document.getElementById("modalBuilding").textContent = this.dataset.building;
                document.getElementById("modalCategory").textContent = this.dataset.category;
                document.getElementById("modalDetail").textContent = this.dataset.detail;
                document.getElementById("deleteForm").action = "/delete/" + this.dataset.id;

                modal.style.display = "flex";
            });
        });
        
        document.getElementById("modalCloseBtnX").addEventListener("click", function () {
            modal.style.display = "none";
        });
        
        closeX.addEventListener("click", function () {
            modal.style.display = "none";
        });
        
        modal.addEventListener("click", function (e) {
            if (e.target === modal) modal.style.display = "none";
        });
      });
     </script>
</body>
</html>
