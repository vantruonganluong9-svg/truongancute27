<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Lời tạm biệt CNTT-TT</title>

  <style>
    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
      font-family: Arial, sans-serif;
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      overflow: hidden; 
    }

    /* --- GIAO DIỆN MÀN HÌNH CHỜ --- */
    #start-screen {
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 100;
      transition: opacity 0.5s ease;
    }

    #start-btn {
      padding: 20px 50px;
      font-size: 28px;
      font-weight: bold;
      background: #93c5fd;
      color: #0f172a;
      border: none;
      border-radius: 15px;
      cursor: pointer;
      box-shadow: 0 10px 20px rgba(0,0,0,0.3);
      transition: transform 0.2s, background 0.2s;
    }

    #start-btn:hover {
      transform: scale(1.05);
      background: #bfdbfe;
    }

    /* --- GIAO DIỆN ĐẾM NGƯỢC --- */
    #countdown-screen {
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: linear-gradient(135deg, #0f172a, #1e293b, #334155);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 90;
      transition: opacity 0.5s ease;
    }

    #countdown-text {
      font-size: 120px;
      color: #93c5fd;
      font-weight: bold;
      text-shadow: 0 0 20px rgba(147, 197, 253, 0.5);
    }

    /* Hiệu ứng bật nảy (pop) cho từng số đếm ngược */
    .pop-anim {
      animation: pop 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
    }

    @keyframes pop {
      0% { transform: scale(0.5); opacity: 0; }
      100% { transform: scale(1); opacity: 1; }
    }

    /* --- LỚP ẨN NỘI DUNG --- */
    .hidden {
      display: none !important;
    }

    /* --- GIAO DIỆN BỨC THƯ --- */
    .box {
      width: 85%;
      max-width: 900px;
      min-height: 500px; 
      background: rgba(255,255,255,0.08);
      backdrop-filter: blur(10px);
      padding: 40px;
      border-radius: 25px;
      box-shadow: 0 0 30px rgba(0,0,0,0.3);
      animation: fadeIn 1.5s ease;
      z-index: 10; 
      position: relative;
    }

    h1 {
      text-align: center;
      margin-bottom: 30px;
      font-size: 32px;
      color: #93c5fd;
      min-height: 38px;
    }

    p {
      font-size: 18px;
      line-height: 1.8;
      margin-bottom: 20px;
      text-align: justify;
      min-height: 25px;
    }

    .highlight {
      color: #facc15;
      font-weight: bold;
    }

    .end {
      text-align: center;
      margin-top: 35px;
      font-size: 20px;
      color: #f9a8d4;
      font-weight: bold;
      min-height: 25px;
    }

    /* --- DÒNG BÁI BAI CUTE --- */
    .bye-text {
      text-align: center;
      margin-top: 15px;
      font-size: 22px;
      color: #facc15;
      font-weight: bold;
      min-height: 28px;
      opacity: 1;
    }

    /* --- HIỆU ỨNG BAY LÊN & BIẾN MẤT --- */
    @keyframes floatUpAndFadeOut {
      0% {
        transform: translateY(0);
        opacity: 1;
      }
      100% {
        transform: translateY(-80px);
        opacity: 0; 
      }
    }

    .float-up-bye {
      animation: floatUpAndFadeOut 8s ease-in-out forwards; 
    }

    .credit {
      text-align: right;
      margin-top: 30px;
      font-size: 14px;
      color: #cbd5e1;
      font-style: italic;
      opacity: 0.7;
      min-height: 20px;
    }

    /* --- CON TRỎ NHẤP NHÁY LÚC GÕ CHỮ --- */
    .cursor {
      color: #93c5fd;
      font-weight: bold;
      animation: blink 0.7s infinite;
    }

    @keyframes blink {
      0%, 100% { opacity: 1; }
      50% { opacity: 0; }
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>

<body>

  <audio id="bg-music" loop>
      <source src="nhac.mp3" type="audio/mpeg">
  </audio>

  <!-- MÀN HÌNH CHỜ -->
  <div id="start-screen">
      <button id="start-btn">Bắt Đầu</button>
  </div>

  <!-- MÀN HÌNH ĐẾM NGƯỢC -->
  <div id="countdown-screen" class="hidden">
      <div id="countdown-text">3</div>
  </div>

  <!-- MÀN HÌNH NỘI DUNG CHÍNH -->
  <div class="box hidden" id="main-content">
    <h1 id="txt-1"></h1>
    <p id="txt-2"></p>
    <p id="txt-3"></p>
    <p id="txt-4"></p>
    <p id="txt-5"></p>
    <div class="end" id="txt-6"></div>
    <div class="bye-text" id="txt-7"></div>
    <div class="credit" id="txt-8"></div>
  </div>

  <script>
    const story = [
      { id: 'txt-1', text: '💻 Gửi lớp học phần Công nghệ Thông tin và Truyền thông thương iu ✨' },
      { id: 'txt-2', text: 'Vậy là nay tụi mình cũng phải nói lời tạm biệt rồi haaa. Từ những buổi học còn ngơ ngác, những lần thuyết trình quá trời quá đất, những pha deadline dí sát nút, cho tới lúc đau đầu vì bài tập lớn cuối học phần… giờ nghĩ lại cũng thấy vui ghê 😭' },
      { id: 'txt-3', text: 'Tui muốn gửi lời chúc đến cả <span class="highlight">52 thành viên</span> của lớp mình: chúc mọi người có một kỳ thi thật tốt, luôn <span class="highlight">bình tĩnh – tự tin – chiến thắng 💪🔥</span> Công phá bài tập lớn cuối học phần thật mượt, thật đỉnh luôn nhaaaa ✨' },
      { id: 'txt-4', text: 'Cũng cảm ơn <span class="highlight">thầy Diệp</span> vì đã đồng hành cùng lớp trong suốt thời gian qua. Dù có những lúc tụi em “hơi công nghệ” quá mức 😭 nhưng chắc chắn đây sẽ là một học phần đáng nhớ đối với tụi em.' },
      { id: 'txt-5', text: 'Sau này nếu có vô tình gặp lại nhau ở đâu đó, mong mọi người vẫn sẽ nhớ về lớp học phần này, nhớ về thầy… và đừng quên tui nữa hi hi' },
      { id: 'txt-6', text: 'Chúc tất cả chúng ta sẽ luôn thành công trên con đường riêng của mình 🌷' },
      { id: 'txt-7', text: 'Sẽ nhớ các bạn lắm lắm :33 bái baiiii 👋' },
      { id: 'txt-8', text: 'Ý tưởng-An làm hì hì' }
    ];

    function typeWriterEffect(texts, index) {
        if (index >= texts.length) return; 
        
        let el = document.getElementById(texts[index].id);
        
        let tokens = texts[index].text.match(/(<[^>]+>)|./gu);
        let i = 0;
        let currentHTML = "";
        
        function typeChar() {
            if (i < tokens.length) {
                currentHTML += tokens[i];
                el.innerHTML = currentHTML + '<span class="cursor">|</span>';
                i++;
                
                let speed = Math.random() * 20 + 20; 
                setTimeout(typeChar, speed);
            } else {
                el.innerHTML = currentHTML; 

                // Gõ xong dòng bái bai thì kích hoạt hiệu ứng bay lên + biến mất 
                if (texts[index].id === 'txt-7') {
                  setTimeout(() => {
                    el.classList.add('float-up-bye');
                  }, 1000);
                }

                setTimeout(() => {
                    typeWriterEffect(texts, index + 1);
                }, 500); 
            }
        }
        
        typeChar(); 
    }

    document.getElementById('start-btn').addEventListener('click', function() {
        var startScreen = document.getElementById('start-screen');
        var countdownScreen = document.getElementById('countdown-screen');
        var countdownText = document.getElementById('countdown-text');
        var audio = document.getElementById('bg-music');
        
        // Mở khóa âm thanh của trình duyệt ngay khi click (play xong pause lại)
        audio.play().then(() => {
            audio.pause();
            audio.currentTime = 0;
        }).catch(err => console.log("Không thể mở khóa âm thanh: ", err));

        // Mờ màn hình chờ
        startScreen.style.opacity = '0';
        
        setTimeout(function() {
            startScreen.style.display = 'none';
            
            // Hiển thị màn hình đếm ngược
            countdownScreen.classList.remove('hidden');
            let count = 3;
            countdownText.innerText = count;
            countdownText.classList.add('pop-anim');

            // Bắt đầu đếm ngược
            let countdownInterval = setInterval(function() {
                count--;
                if (count > 0) {
                    countdownText.innerText = count;
                    // Reset animation để hiệu ứng pop chạy lại cho mỗi số
                    countdownText.classList.remove('pop-anim');
                    void countdownText.offsetWidth; // trigger reflow
                    countdownText.classList.add('pop-anim');
                } else {
                    // Khi đếm xong, dọn dẹp và chuyển sang nội dung chính
                    clearInterval(countdownInterval);
                    countdownScreen.style.opacity = '0';
                    
                    setTimeout(function() {
                        countdownScreen.style.display = 'none';
                        document.getElementById('main-content').classList.remove('hidden');
                        
                        // KHI ĐẾM XONG 3 2 1: Bắt đầu phát nhạc
                        audio.play().catch(err => console.log("Trình duyệt chặn nhạc: ", err));
                        
                        // Đợi một chút rồi bắt đầu hiệu ứng gõ chữ
                        setTimeout(() => {
                            typeWriterEffect(story, 0);
                        }, 500);
                        
                    }, 500); // Đợi màn hình đếm ngược mờ đi
                }
            }, 1000); // Đổi số mỗi giây (1000ms)

        }, 500); // Đợi màn hình chờ mờ đi
    });

  </script>

</body>
</html>