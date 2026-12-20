<?php
/*
  * POTI-board EVO v8.01.3 lot.20261220
  * POTI-board redevelopment team >> https://paintbbs.sakura.ne.jp/poti/
  *
  * configuration file of POTI-board EVO
  * Japanese is left in the comments for the convenience of translation.
  *
*/
/* ---------- 最初に設定する項目 (set first) ---------- */
// 管理者パスワード
// 必ず変更してください。
// 管理員密碼，請確保更改它。
$ADMIN_PASS = "adminpass";

// 最大ログ数
// 古いログから順番に消えます
// 最大帖子數。 最舊的日誌將按順序消失。
define("LOG_MAX", "3000");

// テーマ(テンプレート)のディレクトリ。"/"まで
//テンプレートが入っているディレクトリを指定してください。
// 別のディレクトリにしたい場合は設定してください。
// 初期値は basic_tw/ です。
//主題文件目錄設置。 請在末尾添加"/"。

define("SKIN_DIR", "basic_tw/");

// 設置場所のURL。phpのあるディレクトリの"/"まで
// メール通知のほか、シェアボタンなどで使用
// 用於電子郵件通知，共享按鈕等。
// poti-board.php所在的目錄。
// 請在末尾添加"/"。
define("ROOT_URL", "https://example.com/oekaki/");

//掲示板のタイトル（<title>とTOP）
//留言板標題（<title>和TOP）
define("TITLE", "Paint BBS");

//「ホーム」へのリンク
// 自分のサイトにお絵かき掲示板がある、という慣習からのものです。
// 自分のサイトのURL（相対パスも可）をどうぞ。
// 設置HOME鏈接。
// 鏈接到您自己的網站的URL。
define("HOME", "../");

// 画像アップロード機能を 使う:1 使わない:0
// 使わない:0 でも お絵かき機能は使えます。
// 管理画面で画像アップロードできます。
// 您要使用圖片上傳功能嗎？
// 用：1 不用：0
// 管理員不受此設置的影響。
define("USE_IMG_UPLOAD","1");

// 画像のないコメントのみの新規投稿を拒否する する:1 しない:0
// する:1 でも管理画面からはコメントのみの投稿ができます。
// 如果設置，他們將無法投稿沒有圖片的信息。
// 拒絕:1 不要拒絕:0
// 管理員不受此設置的影響。
define("DENY_COMMENTS_ONLY", "0");

//使用PaintBBS NEO 是:1 否:0 
define("USE_PAINTBBS_NEO", "1");
//使用shi-painter 是:1 否:0 
define("USE_SHI_PAINTER", "1");
//使用litaChix 是:1 否:0 
define("USE_CHICKENPAINT", "1");
//使用 Tegaki  是:1 否:0
define("USE_TEGAKI", "1");
//使用 Axnos Paint  是:1 否:0
define("USE_AXNOS", "1");
//使用Klecks 是:1 否:0 
define("USE_KLECKS", "1");
//無論設置如何，都允許管理員使用所有應用程序
// 是:1 否:0 
define('ALLOW_ADMINS_TO_USE_ALL_APPS_REGARDLESS_OF_SETTINGS', '1');
// 無論設定如何，都允許所有應用程式繼續繪圖
// 是:1 否:0 
define('ALLOW_ALL_APPS_TO_CONTINUE_DRAWING', '0');

/*----------絶対に設定が必要な項目はここまでです。ここから下は必要に応じて。----------*/
/* 這樣就完成了基本設置。從這裡開始，根據需要進行設置。 */

/* ------------- タイムゾーン (timezone) ------------- */

// List of Supported Timezo	nes is here. 
// https://www.php.net/manual/en/timezones.php
define("DEFAULT_TIMEZONE","Asia/Taipei");

/* ---------- SNS連携 (Link with SNS) ---------- */

// シェアボタンを表示する する:1 しない:0
// 顯示共享按鈕 是：1 否：0
// 根據在安裝位置的URL中設置的ROOT_URL的URL創建一個鏈接
define("SHARE_BUTTON", "1");

/* ---------- スパム対策 (反垃圾郵件) ---------- */

// 正規表現を使うことができます
// 全角半角スペース改行を考慮する必要はありません
// スペースと改行を除去した文字列をチェックします
// 即使投稿的字符串包含換行符或空格，也會被判斷為相同的字符串並被拒絕。
// 這是因為檢查了沒有空格和換行符的字符串。
// 什麼都沒設置的例子 array();

// 拒絶する文字列
// 字符串黑名單。支持正則表達式。
$badstring = array("irc.s16.xrea.com","Unsolicitedad");

//拒絶するurl
//網址黑名單
$badurl = array("example.com","www.example.com");

// 名稱字符串黑名單
// Prohibited names (supports regular expressions)
$badname = array("ブランド","郵購","通販");

// 初期設定では「"通販"を含む名前」の投稿を拒絶します
// ここで設定したNGワードが有効になるのは「名前」だけです
// 本文に「通販で買いました」と書いて投稿する事はできます
//默認情況下，它拒絕在其名稱中包含“郵購”。

// 名前以外の項目も設定する場合は
// こことは別の設定項目
// 拒絶する文字列で

//如果要設置名稱以外的項目
//請設置“字符字符串黑名單”。


// AとBが両方あったら拒絶。
// 如果同時滿足條件 A 和 B，則拒絕投稿。
$badstr_A = array("cheep","lowprice","copy","focusonquality","massarrival");
$badstr_B = array("Chanel","Supreme","Balenciaga","brand");

// 支持正則表達式
// 什麼都沒設置的例子 array();

//當兩個NG詞 A 和 B 存在時拒絕。
//這放寬了限制。

// 一つの単語で拒絶する場合は
// こことは別の設定項目
// 拒絶する文字列で

// 如果沒有CJK漢字或日文字符，則拒絕  拒絶:1 不拒絕 :0
define("USE_JAPANESEFILTER", "0");

// Reject posts with links.
// 禁止和拒絕將URL寫入内文	 拒絶:1 不拒絕 :0

define("DENY_COMMENTS_URL", "0");
// 管理員不受此設置的影響。

//使用 URL 輸入字段 是:1 否:0
define("USE_URL_INPUT_FIELD", "1");
//否：0，URL字段從表單輸入字段中消失。
// 即使表單是偽造的，也不會輸入 URL。
//No: 0, the URL field disappears from the form input fields.
// Even if the form is faked, the URL will not be entered.

// Close threads after X days. 
// Setting "365" days will close threads older than 1 year.
// Set to 0 to disable.
// X 天后關閉線程。
// 設置“365”天將關閉超過 1 年的線程。
// 設置為 0 以禁用。
define("ELAPSED_DAYS","365");

// Reject files with the following image hashes.
// 拒絕以下影像檔案的哈希值。
$badfile = array("dummyhash","dummyhash2");

// 拒絶するホスト
//要拒绝的主机名黑名单
$badip = array("addr.dummy.com","addr2.dummy.com");

// Reject posts from IP addresses that cannot be reverse-resolved to a hostname
// (1: Enabled, 0: Disabled)
// 拒絕來自無法反向解析為主機名稱的 IP 位址的發文
//（是:1 否:0）
define("REJECT_IF_NO_REVERSE_DNS", "0");

// 注意：許多使用者的 IP 位址可能無法進行反向解析。
// 將此設為 "1" 可能會導致部分合法使用者無法發文。

// Note: Many users may have IP addresses that cannot be reverse-resolved.
// Setting this to "1" may prevent some legitimate users from posting.

// Reject administrator logins from IP addresses that cannot be reverse-resolved to a hostname
// (1: Enabled, 0: Disabled)

define("REJECT_IF_NO_REVERSE_DNS_ADMIN_LOGIN", "0");

// Note: Setting this to true may prevent legitimate administrators from logging in.
// Login should generally work over major ISP connections, but on connections where
// the IP may change—such as public Wi-Fi—legitimate administrators may be unable to log in.

// Store in SESSION when a banned host accesses the site  
// 當有禁止主機存取時，將其儲存至 SESSION  
//（是:1 否:0）
define("USE_BADHOST_SESSION_CACHE", "0");

// 注意：會將禁止主機的判定結果快取至 SESSION。
// 一旦被標記為禁止主機，除非重新啟動瀏覽器，否則不會解除。
// Note: Caches bad host detection result in the session.
// Once flagged, it won't be cleared until the browser is restarted.

/* ---------- メール通知設定(email notification settings) ---------- */
// メール通知機能を使う使わないを設定する項目はここにはありません。
// noticemail.inc を potiboard.php と同じディレクトリにアップロードすると
// メール通知機能が自動的にオンになります。
//沒有可以設置是否使用電子郵件通知功能的項目。
//當noticemail.inc檢測到它已被上載到potiboard.php所在的目錄時
//電子郵件通知功能將自動打開。

// 即使管理員投稿，我們也會通過電子郵件通知您 不發送郵件:1 發送郵件:0
// Notify by email what the administrator posted (OFF:"1", ON"0").
define("NOTICE_NOADMIN", "0");

// メール通知先
// Mail address where the mail notifications will be sent.
define("TO_MAIL", "root@example.com");

// メール通知に本文を付ける 付ける:1 付けない:0
// Add a body to the mail notifications (Yes: 1, No: 0)
define("SEND_COM", "1");

/* ---------- メイン設定(main settings) ---------- */
// 名稱字符數限制。設置半角數字。
// Maximum number of characters that can be used in the "name" field.
define("MAX_NAME", "100");

// 電子郵件地址字符數限制。設置半角數字。
// Maximum number of characters that can be used in the "mail address" field.
define("MAX_EMAIL", "100");

// 標題字符數限制。設置半角數字。
// Maximum number of characters that can be used in the "subject" field.
define("MAX_SUB", "100");

// 內文字符數限制。設置半角數字。
// Maximum number of characters that can be used in the "body" field.
define("MAX_COM", "1000");

// 一頁顯示的線程數
// Number of articles to display per page
define("PAGE_DEF", "10");

// 目錄模式下每頁顯示的圖像數量
// Number of images displayed per page in catalog mode 
define("CATALOG_PAGE_DEF", "30");

// 1スレ内のレス表示件数(0で全件表示)
// レスがこの値より多いと古いレスから省略されます
// 返信画面で全件表示されます
// [新規投稿は管理者のみ]にした場合の 0 はレスを表示しません
// How many replies will be displayed per thread (If "0" display all)
// If the number of replies is bigger than this value, 
// the oldest will be omitted. 
// All items will be displayed on the reply mode.
// If [only admins can post new articles] mode is enabled, no reply display as "0".
define("DSP_RES", "7");

// 文字色選択を使用する する:1 しない:0
// 要対応テーマ
// Use font color selection, (1: Enabled, 0: Disabled)
// Needed a theme for this feature
define("USE_FONTCOLOR", "0");


// 可以投稿的文件大小限制 KB 
// Maximum size allowed for the images in the posts (in KB).
define("MAX_KB", "2048");

// 顯示圖片的最大尺寸（如果超出限制，它將減少。
// Maximum display size of posted images.
// If any size is bigger than these values, the image will be shrinken
// to the maximum value.
define("MAX_W", "600");	//幅(width)
define("MAX_H", "600");	//高さ(height)

// The maximum size for width and height during upload, any larger will be resized.
// 上傳時寬度和高度的最大尺寸，超出此尺寸將被重新調整大小。
define("MAX_W_PX", "1024"); //幅(width)
define("MAX_H_PX", "1024"); //高さ(height)

// 回复時發送圖像 是：1 否：0
// ※繪圖小程序的使用也已鏈接。
// Allow image comments, "1" to enable.
define("RES_UPLOAD", "1");

// 顯示回复時使用的圖像尺寸（如果超出限制，它將減少。
// Maximum display size of posted images.
// When posting a response.
define("MAX_RESW", "400");	//幅 (width)
define("MAX_RESH", "400");	//高さ (height)

// レス画像貼りを許可した場合の画像付きレスを表示させる件数
// 1スレで表示させるレスを画像付きレス表示数になるまで省略します
// 返信画面で全件表示されます
// (例) ※0が文字レス,iが画像レス
// 0i0ii の場合。画像付きレス表示数2だと → 0ii に省略されます
// Number of responses to be displayed at Allow image pasting in response
// All items will be displayed on the reply mode.
define("DSP_RESIMG", "2");

// 顯示ID 是:1 否:0
// To show ID, set "1", if not, set "0".
define("DISP_ID", "1");

// 自動鏈接網址 是:1 否:0
// Automatically transform URLs to links (Yes: 1, No: 0)
define("AUTOLINK", "1");

//使用 Markdown 語法鏈接 是:1 否:0
//Use Markdown syntax links (Yes: 1, No: 0)
define("MD_LINK", "0");

// 將名稱作為必填項 是:1 否:0
// Force new posts to have a NAME (Yes: 1, No: 0)
define("USE_NAME", "0");
define("DEF_NAME", "anonymous");//未輸入時要分配的字符(default name)

// 將内分作為必填項 是:1 否:0
// Force new posts to have a BODY message (Yes: 1, No: 0)
define("USE_COM", "0");
define("DEF_COM", "no body");	//未輸入時要分配的字符(default letter body)

// 將標題作為必填項 是:1 否:0
// Force new posts to have a title (Must have a title: 1, Must not have a title: 0)
define("USE_SUB", "0");
define("DEF_SUB", "no title");	//未輸入時要分配的字符(default title)

// 回复時引用線程標題 是:1 否:0
// Quote the thread title in new responses (Yes: 1, No: 0)
define("USE_RESUB", "1");

// 在每個主題中顯示回复表單  是:1 否:0
// Display the post form in each thread (Yes: 1, No: 0)
define("RES_FORM", "0");

// 即使您進行編輯，也不要更改投稿日期和時間 不會改變:1 改變:0 
define("DO_NOT_CHANGE_POSTS_TIME", "0");
// 通常為 改變:0。
// 這是不希望在日記中更改投稿日期的人的設置項目。

// 在回複視圖中顯示下一個和上一個線程的圖像 是:1 否:0
// Show images of next and previous threads in reply view
define("VIEW_OTHER_WORKS", "1");

// 顯示[管理模式]的鏈接 是：1 否：0
define("USE_ADMIN_LINK", "1");
// 否：0 在管理模式下隱藏鏈接。

/* ---------- お絵かき設定(paint mode settings) ---------- */

// 使用繪圖小程序 用作繪圖板: 1 不使用繪圖小程序:0
define("USE_PAINT", "1");

// If a drawing size smaller than this is input, it will be the minimum value set here.
// 如果输入的绘图尺寸小于此值，它将被设置为此处设置的最小值。
define("PMIN_W", "300");	//幅 (width)
define("PMIN_H", "300");	//高さ (height)

// If a drawing size larger than this is input, the maximum value set here will be used.
// 如果输入的绘图尺寸大于此值，将使用此处设置的最大值。
define("PMAX_W", "800");	//幅 (width)
define("PMAX_H", "800");	//高さ (height)

// 繪圖時的默認尺寸
// paint mode default size
define("PDEF_W", "300");	//寬 (width)
define("PDEF_H", "300");	//高 (height)

// 顯示繪圖時間 是:1 否:0
// Display the drawing time (1: Enabled, 0: Disabled)
// Displays for how long you have been drawing
define("DSP_PAINTTIME", "1");

// 調色板數據文件名
// File name of palette data
define("PALETTEFILE", "palette.txt");

// 使用調色板數據文件切換功能 是:1 否:0 
// 如果無法準備要切換的調色板數據文件，則設置為“否”。
// Use the palette data file switching function (1: Enabled, 0: Disabled)
// If the palette data file to be switched cannot be prepared, set this to "0".
define("USE_SELECT_PALETTES", "0");


// 使用調色板數據文件切換功能  是:1 。進行此設置時的調色板數據文件名。
// File name of palette data when Use the palette data file switching function:"1"
// 在初始調色板 Palette.txt 和 Yakou-san調色板 Palette.dat 之間切換時。
// ↓
$pallets_dat=array(["normal","palette.txt"],["pro","palette.dat"]);
// ["パレット名","ファイル名"]でひとつ。それをコンマで区切ります。
// パレット名とファイル名は""で囲ってください。
// 設定範例
// $pallets_dat=array(["調色板1","1.txt"],["調色板2","2.txt"],["調色板3","3.txt"]);

// 使用“保存過程” 是:1 否:0
// Enable animations (1: Enabled, 0: Disabled)
define("USE_ANIME", "1");

// “保存過程”的默認複選框 checkd:1　notcheckd:0
// Use the animation function by default (1: Enabled, 0: Disabled)
define("DEF_ANIME", "1");


// 過程再生速度 超高速 :-1 高速:0 中速:10 低速:100 超低速:1000
// Speed of animation playback. Possible values are:
// super fast:"-1", fast:"0", normal:"10", slow:"100", super slow:"1000"
define("PCH_SPEED", "0");

// 使用續繪功能 是:1 否:0
// Allow to continue drawings after leaving: (1: Enabled, 0: Disabled)
define("USE_CONTINUE", "1");

// 在“續繪”時。即使投稿新帖子也需要密碼 要求輸入密碼:1 無需密碼:0
// 如果將其設置為“無需密碼:0”。 選擇新帖子後，任何人都可以繪製延續。
// CONTINUE PASSWORD
// If set to 1, you  will need the delete password to continue with newly posted pictures.
// (1: The deletion password will be required, 0: No password required)
// However, anyone will be able to continue with a drawing when the mode is set to "0".
define("CONTINUE_PASS", "0");

/* ---------- 從這裡開始通常是不變的 ---------- */

// 如果您確實需要更改它，請使用Google翻譯。
// 不便之處，敬請原諒。

/* ---------- 詳細設定(Advanced Setting) ---------- */
// このスクリプト名。変更することをおすすめしません。
// The name of the main script. Do not modify this value unless you have a good
// reason to do so.
define("PHP_SELF", "potiboard.php");
// ログファイル名
// The name of the log files.
define("LOGFILE", "img.log");
define("TREEFILE", "tree.log");

// 画像保存ディレクトリ。potiboard.phpから見て
// Image directory (directory root is where potiboard.php is loacted within)
define("IMG_DIR", "src/");
// サムネイル保存ディレクトリ
// Thumbnail directory (directory root is where potiboard.php is loacted within)
define("THUMB_DIR", "thumb/");
// テンポラリディレクトリ
// Temporary directory
define("TEMP_DIR", "tmp/");
// 動画(PCH)保存ディレクトリ
// Directory name of pch file
define("PCH_DIR", "src/");
// 入り口ファイル名
// Name of the index file.
define("PHP_SELF2", "index.html");
// 1ページ以降の拡張子
// File extensions for the static pages.
define("PHP_EXT", ".html");

// サムネイルを作成する する:1 しない:0
// Create thumbnail (1: Enabled, 0: Disabled).
define("USE_THUMB", "1");

// サムネイルの品質  0(品質は最低、サイズは小)～100(品質は最高、サイズは大)の範囲内
// Thumbnail quality.
// You can set this value to any numeric value from 0 to 100.
// The higher the number, the higher the quality, but the larger the size.
define("THUMB_Q", "92");
// クッキー保存日数
// Cookie expiration time (in days)  
define("SAVE_COOKIE", "30");
// 連続投稿秒数
// Number of consecutive posting seconds
define("RENZOKU", "10");
// 画像連続投稿秒数
// Number of seconds for continuous posting of images
define("RENZOKU2", "20");
// 強制sageレス数( 0 ですべてsage)
// Threshold for threads not to surface ("0" applies to all )
define("MAX_RES", "20");
// ID生成の種
// Seed of ID
define("ID_SEED", "ID_SEED");
// そろそろ消える表示のボーダー。最大ログ数からみたパーセンテージ
// Threshold that disappears soon. Percentage from maximum log count.
define("LOG_LIMIT", "92");

// [新規投稿は管理者のみ]にする する:1 しない:0
// する(1)にした場合、管理者パス以外での新規投稿はできません
// Only admins can post new articles (Yes: 1, No: 0)
// If set to "1", the administrator will require to enter their password when creating new articles.
define("DIARY", "0");

// PNG画像のファイルサイズが設定値より大きな時はJPEGに変換
// アップロードしたPNG画像もJPEGに変換します
// JPEGに変換した画像ともとのPNG画像を比較してファイルサイズが小さなほうを投稿します。
// 単位kb
// Maximum size, in KB, for PNG files.
// Files that exceed this value will be compressed as JPEG files.
define("IMAGE_SIZE", "512");	

// Maximum file size limit for the log file (in MB)
// Setting a large value may cause instability.
// 日誌檔案的最大檔案大小限制（單位：MB）
// 設定過大的值可能會導致不穩定。
define("MAX_LOG_FILESIZE", "15");

// フォーム下の追加お知らせ
// (例)"<li>お知らせデース</li>
//     <li>サーバの規約でアダルト禁止</li>"
// 要対応テーマ
// Additional notice (needs a corresponding theme)
$addinfo="";

// 連続・二重投稿対象セキュリティレベル
// ※連続・二重投稿チェック対象を決める条件
// 0:最低　…　チェックしない
// 1:低　　…　ホストが同じログの場合(従来の条件)
// 2:中　　…　低レベルの条件に加え、名前・メールアドレス・URL・題名のいずれかが同じ場合
// 3:高　　…　低レベルの条件に加え、名前・メールアドレス・URL・題名のいずれかが類似率を上回る場合
// 4:最高　…　無条件でチェック。最新ログ20件と連続・二重投稿チェックする事になる
// ※中・高レベルのとき、未入力項目は無視
// Consecutive post security check level
// "0": Disabled
// "1": Reject if, the host is the same.
// "2": Reject if, the host, the name, the email address and the title are the same.
// "3": Reject if, the host, the name, the email address and the title are the same, depending on the similarity percentage.
// "4": Unconditionally check from the last 20 posts.
define("POST_CHECKLEVEL", "2");

// 連続・二重投稿対象セキュリティレベルが 高 のときの類似率(単位％)
// Similarity percentage for post check level 3.
define("VALUE_LIMIT", "80");

// 二重投稿セキュリティレベル
// ※二重投稿とみなす条件
// 0:最低　…　本文が一致し、画像なしの場合(従来の条件)
// 1:低　　…　本文が一致する場合
// 2:中　　…　本文が類似率(中)を上回る場合
// 3:高　　…　本文が類似率(高)を上回る場合
// Duplicate post check
// "0": No image and same post content
// "1": Duplicate post content
// "2": Similar post content (middle)
// "3": Similar post content (high)
define("D_POST_CHECKLEVEL", "1");

// 二重投稿セキュリティレベルが 中 のときの類似率(単位％)
// Similirarity percentage for duplicate post check on level 2
define("COMMENT_LIMIT_MIDDLE", "90");

// 二重投稿セキュリティレベルが 高 のときの類似率(単位％)
// Similirarity percentage for duplicate post check on level 3
define("COMMENT_LIMIT_HIGH", "80");

// 言語設定
// Language 
//In case of utf-8, it is the same no matter what you set.
define("LANG", "English");

/* ---------- SNS share function advanced settings ---------- */

// Servers displayed in the list when sharing on SNS
//Example ["Display name","https://example.com (SNS server URL)"], (comma is required at the end)

$servers =
[

	["X","https://x.com"],
	["Bluesky","https://bsky.app"],
	["Threads","https://www.threads.net"],
	["Pawoo","https://pawoo.net"],
	["fedibird.com","https://fedibird.com"],
	["misskey.io","https://misskey.io"],
	["xissmie.xfolio.jp","https://xissmie.xfolio.jp"],
	["misskey.design","https://misskey.design"],
	["nijimiss.moe","https://nijimiss.moe"],
	["sushi.ski","https://sushi.ski"],

];

// Width and height of window to open when SNS sharing

//window width initial value 600
define("SNS_WINDOW_WIDTH","600"); 
//window height initial value 600 
define("SNS_WINDOW_HEIGHT","600");

/* ---------- お絵かき詳細設定(Advanced Setting for OEKAKI) ---------- */


// テンポラリ内のファイル有効期限(日数)
// How many days until the files in the temporary folder expire.
define("TEMP_LIMIT", "3");

// 初期レイヤー数［しぃペインターのみ］
// ※お絵かき中にレイヤー増やせるのであまり意味無い
// Default amount of layers (only Shi-Painter)
define("LAYER_COUNT", "3");

// アンドゥの回数(デフォルト)
// Maximum number of undos
define("UNDO", "90");

// アンドゥを幾つにまとめて保存しておくか(デフォルト)
// Number of undos to be bundled
define("UNDO_IN_MG", "45");

// PNGの減色率とJPEGの圧縮率
// 要対応テーマ
// PNG color reduction rate and JPEG compression rate
// Needed a theme for this feature
define("COMPRESS_LEVEL", "15");

// キャンバスクオリティの選択肢［しぃペインターのみ］
// ※最初の値がデフォルトになります
// Canvas quality choices (only Shi-Painter)
// Do not touch if you are not sure, as it may run out of memory
$qualitys = array("1","2","3","4");

// セキュリティ関連－URLとクリック数かタイマーのどちらかが設定されていれば有効
// ※十分テストした上で設定して下さい
// Countermeasures against vandalism
// Please set after thorough testing.

// セキュリティクリック数。設定しないなら""で
// Minimum number of drawing processes required; Not set:""
define("SECURITY_CLICK", "");
// セキュリティタイマー(単位:秒)。設定しないなら""で
// Minimum required drawing time(Seconds); Not set:""
define("SECURITY_TIMER", "");

// ペイント画面のパスワードの暗号鍵
// あまり頻繁に変えないように
// Encryption key for paint mode. (don"t change it too often)
define("CRYPT_PASS","fbgtK4pj9t8Auek");

// ↑ 暗号化と解読のためのパスワード。
// phpの内部で処理するので覚えておく必要はありません。
// 管理パスとは別なものです。
// 適当な英数字を入れてください。
// This is the internal encryption password.
// This is not the administrator password.

//Use an older version of CheerpJ Yes:1 No:0
//If there is a problem with the latest version, do this:1
define("USE_CHEERPJ_OLD_VERSION","0");

/* ------------- トラブルシューティング(trouble shooting) ------------- */

//問題なく動作している時は変更しない。

// urlパラメータを追加する する:1 しない:0
// ブラウザのキャッシュが表示されて投稿しても反映されない時は1。
// If the cache of the browser is displayed and not reflected even after posting, set "1".
define("URL_PARAMETER", "0");

// Permission values for the files and directories created and modified by the script.
// You should only change these lines if you get permission errors in your server when
// using the board.

// Image and HTML file permissions.
define("PERMISSION_FOR_DEST", 0606); // default: 0606
// Log file permissions (used internally by the script)
define("PERMISSION_FOR_LOG", 0600); // default: 0600
// Directory permissions for saving images and other files
define("PERMISSION_FOR_DIR", 0707); // default: 0707
// Permissions for this configuration file (config.php)
define("PERMISSION_FOR_CONFIG", 0600); // default: 0600

// Skinny.php cache and directory permissions
// Set in Skinny.php.

// GD2のImageCopyResampledでサムネイルの画質向上 させる:1 させない:0
// 不具合がある場合のみ 0
// Improve thumbnail image quality by using the ImageCopyResampled function 
// of PHP's GD library.
// This option should be enabled ("1") in most cases.
// But if it causes problems, set this to "0" (disabled) 
define("RE_SAMPLED", "1");

/*safety*/

// Deny display in iframe:  (1: Deny, 0: Allow)
// We strongly recommend "Deny" to avoid security risks.
define("X_FRAME_OPTIONS_DENY", "1");

//Reject if admin password is wrong for her 5 times in a row
// (1: Enabled, 0: Disabled) 
// 1: Enabled for more security, but if the login page is locked it will take more effort to unlock it.

define("CHECK_PASSWORD_INPUT_ERROR_COUNT", "0");

// Access via ftp etc.
// Remove the `templates/errorlog/error.log` and you should be able to login again.
//This file contains the IP addresses of clients who entered an incorrect admin password.

// 拒絕未經由 JavaScript 提交的文章
// 是：1　否：0
// 設為 1 時，將拒絕來自已停用 JavaScript 的用戶端的提交。
// 若 common.js 非相容版本，也會被拒絕。
define("REJECT_WITHOUT_JAVASCRIPT", "1"); 

// 使用 CSP nonce 來限制內嵌 JavaScript 的執行。
// 是：1　否：0
define("USE_CSP_NONCE", "0");

// 注意：啟用此設定可提升安全性，但可能導致範本中的 JavaScript 無法運作。
// 若您使用來自外部網站的 JavaScript（例如 CDN 或 Google Analytics），
// 還必須將這些網域加入下方的允許清單。

// 允許清單
// 當 USE_CSP_NONCE 設為 1 時，不在此清單中的外部網站腳本
// 將基於安全考量而被封鎖。
// 若要使用 Google Analytics 或 CDN 等外部腳本，
// 請以 "https://網域名稱" 的格式加入。
// 若有多個項目，請以逗號分隔。

$csp_allow_hosts = [
	'https://www.googletagmanager.com',
	// 'https://www.google-analytics.com',
	// 'https://cdn.jsdelivr.net/',
];

// 若您已自訂範本，
// 請閱讀「啟用 CSP nonce 時的範本撰寫方式」：
// https://github.com/satopian/poti-kaini-EN/blob/main/README_CSP_nonce_en.md

// 若您已自訂範本,
// 請閱讀「啟用 CSP nonce 時的範本撰寫方式」:
// https://github.com/satopian/poti-kaini-EN/blob/main/README_CSP_nonce_en.md

/* v7 範本相容設定 */

// 此設定項目僅為相容性而存在。

// 在 v8.x 中,為了防止機器人攻擊,已將「投稿」「續繪」「過程」的呼叫方式從 GET 參數改為 POST 請求。
// 但是,如果只接受 POST 請求,就無法接收 v7.x 所使用的 GET 參數值。
// 因此,新增了此設定項目,以便繼續使用 v7.x 規格的範本。

// 是否使用 v7.x 形式的範本?:(是: 1,否: 0)
define("USE_V7_COMPATIBLE_TEMPLATE", "0");

// 預設值為「否」:0。