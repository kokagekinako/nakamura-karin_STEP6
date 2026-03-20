function checkForm() {

    var name = document.getElementById("name").value;
    var companyName = document.getElementById("companyName").value;
    var email = document.getElementById("email").value;
    var age = document.getElementById("age").value;
    var message = document.getElementById("message").value;

    if (name === "" || companyName === "" || email === "" || age === "" || message === "") {
        alert("必須項目が未入力です。入力内容をご確認ください。");

        return false;
    }

    var check = confirm(
        "この内容で送信しますか？\n\n" +
        "名前：" + name + "\n" +
        "会社名：" + companyName + "\n" +
        "メール：" + email + "\n" +
        "年齢：" + age + "\n" +
        "お問い合わせ内容： " + message
    );

    if (check) {
        return true;
    } else {
        return false;

    }
}

const btn = document.querySelector("#colorBtn");
const footer = document.querySelector("footer");

const colors = ["blue", "red", "yellow", "gray"];

let index = 0;

if (btn && footer) {
    btn.addEventListener("click", function () {
        footer.style.backgroundColor = colors[index];
        index = (index + 1) % colors.length;
    });
}