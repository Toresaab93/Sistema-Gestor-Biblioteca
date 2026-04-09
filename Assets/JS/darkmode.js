const body = document.querySelector("body"),
      sidebar = body.querySelector("nav.sidebar"),
      toggle = body.querySelector(".toggle"),
      searchBtn = body.querySelector(".search-box"),
      modeRow = body.querySelector(".mode"), 
      modeSwitch = body.querySelector(".toggle-switch"),
      modeText = body.querySelector(".mode-text");

const savedTheme = localStorage.getItem('theme');
if (savedTheme === 'dark') {
    body.classList.add("dark");
    if(modeText) modeText.innerText = "Light Mode";
}

const toggleDarkMode = () => {
    body.classList.toggle("dark");

    if (body.classList.contains("dark")) {
        if(modeText) modeText.innerText = "Light Mode";
        localStorage.setItem('theme', 'dark'); 
    } else {
        if(modeText) modeText.innerText = "Dark Mode";
        localStorage.setItem('theme', 'light'); 
    }
};

if (modeRow) {
    modeRow.addEventListener("click", () => {
        toggleDarkMode();
    });
} 
else if (modeSwitch) {
    modeSwitch.addEventListener("click", () => {
        toggleDarkMode();
    });
}

if(toggle) toggle.addEventListener("click", () => sidebar.classList.toggle("close"));
if(searchBtn) searchBtn.addEventListener("click", () => sidebar.classList.remove("close"));