# 💰 나의 가계부 (Simple Expense Tracker)

Laravel 12 기반의 간단한 가계부 웹 애플리케이션입니다.
수입과 지출을 기록하고, 잔액을 한눈에 확인할 수 있습니다.

## 주요 기능

- 수입/지출 거래 등록, 조회, 수정, 삭제 (CRUD)
- 카테고리별 분류 (식비, 교통비, 쇼핑, 문화생활, 의료, 월급, 용돈, 기타)
- 총 수입 / 총 지출 / 잔액 요약 대시보드
- 카테고리별 색상 배지
- 반응형 디자인 (Tailwind CSS)

## 기술 스택

- **Backend:** PHP 8.2+, Laravel 12
- **Database:** SQLite
- **Frontend:** Blade 템플릿, Tailwind CSS (CDN)

## 설치 방법

```bash
# 1. 저장소 클론
git clone <repository-url>
cd simple-expense-tracker

# 2. 의존성 설치
composer install

# 3. 환경 설정 파일 생성
cp .env.example .env

# 4. 애플리케이션 키 생성
php artisan key:generate

# 5. SQLite 데이터베이스 파일 생성
touch database/database.sqlite

# 6. 마이그레이션 실행
php artisan migrate
```

## 실행

```bash
php artisan serve
```

브라우저에서 [http://localhost:8000](http://localhost:8000) 접속

## 프로젝트 구조

```
app/
├── Http/Controllers/
│   └── TransactionController.php   # 거래 CRUD 컨트롤러
└── Models/
    └── Transaction.php             # 거래 모델

database/migrations/
└── xxxx_create_transactions_table.php  # 거래 테이블 마이그레이션

resources/views/
├── layouts/
│   └── app.blade.php               # 기본 레이아웃 (헤더, flash 메시지)
└── transactions/
    ├── index.blade.php             # 메인 페이지 (요약, 입력 폼, 목록)
    ├── create.blade.php            # 거래 등록 페이지
    ├── edit.blade.php              # 거래 수정 페이지
    ├── show.blade.php              # 거래 상세 페이지
    └── _form.blade.php             # 공통 폼 partial

routes/
└── web.php                         # Route::resource('transactions', ...)
```

## 데이터베이스 스키마

**transactions 테이블**

| 컬럼 | 타입 | 설명 |
|------|------|------|
| id | bigint | PK, 자동증가 |
| type | enum | 'income' 또는 'expense' |
| category | string | 카테고리명 |
| amount | decimal(10,2) | 금액 |
| description | text (nullable) | 메모 |
| transaction_date | date | 거래일 |
| created_at | timestamp | 생성일시 |
| updated_at | timestamp | 수정일시 |

## 사용법

1. 메인 페이지 상단에서 **총 수입 / 총 지출 / 잔액**을 확인합니다.
2. **"새 거래 추가"** 폼에서 거래 유형(수입/지출), 카테고리, 금액, 날짜를 입력하고 저장합니다.
3. 아래 거래 내역 목록에서 등록된 거래를 확인할 수 있습니다.
4. 각 거래 카드의 **휴지통 아이콘**을 클릭하면 삭제할 수 있습니다.
5. **수정** 링크를 클릭하면 거래 정보를 수정할 수 있습니다.

## 라이선스

[MIT license](https://opensource.org/licenses/MIT)
