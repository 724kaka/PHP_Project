// window.onload = () => {
//   const introVideo = document.getElementById("introVideo");
//   const introScene = document.getElementById("scene-intro");
//   const tapHint = document.getElementById("tapHint");

//   const elevatorVideoScene = document.getElementById("scene-elevator-video");
//   const elevatorVideo = document.getElementById("elevatorVideo");

//   const elevatorIn = document.getElementById("scene-elevator-in");
//   const inputBox = document.getElementById("inputBox");

//   const elevatorColor = document.getElementById("scene-elevator-color");
//   const elevatorColorImg = document.getElementById("elevatorColorImg");
//   const buttonsImg = document.getElementById("buttonsImg");
//   const buttonsGlowImg = document.getElementById("buttonsGlowImg");

// introVideo.addEventListener("ended", () => {
//   tapHint.classList.add("tap-active");
// });

//   introScene.addEventListener("click", () => {
//     if (!tapHint.classList.contains("tap-active")) return; 

//     tapHint.classList.remove("tap-active");
//     tapHint.style.opacity = 0; 
//     tapHint.style.pointerEvents = 'none'; 

//     introScene.classList.add("hidden");
//     elevatorVideoScene.classList.remove("hidden");

//     elevatorVideo.currentTime = 0;
//     elevatorVideo.play();

//     elevatorVideo.onended = () => {
//       elevatorVideoScene.classList.add("hidden");
//       elevatorIn.classList.remove("hidden");

//       setTimeout(() => {
//         inputBox.classList.remove("hidden");
//       }, 1000);
//     };
//   });

//   document.getElementById("goBtn").addEventListener("click", () => {
//     const room = document.getElementById("room").value.trim();
//     const roomNum = parseInt(room);
//     const floor = Math.floor(roomNum / 10);

//     if (!roomNum || isNaN(floor)) {
//       alert("有効な教室番号を入力してください");
//       return;
//     }

//     const greenFloors = Array.from({ length: 38 }, (_, i) => i + 2); 
//     const redFloors = Array.from({ length: 9 }, (_, i) => i + 40);   

//     let color = "blue";
//     if (greenFloors.includes(floor)) color = "green";
//     else if (redFloors.includes(floor)) color = "red";

//     elevatorIn.classList.add("hidden");
//     elevatorColor.classList.remove("hidden");
//     elevatorColorImg.src = `images/elevator-${color}.jpg`;

//     let finalButton = null;

//     if ([4, 5, 6, 7, 8].includes(floor)) finalButton = 4;
//     else if ([9, 10].includes(floor)) finalButton = 9;
//     else if ([11, 12, 13].includes(floor)) finalButton = 12;
//     else if ([14, 15, 16].includes(floor)) finalButton = 15;
//     else if ([17, 18, 19].includes(floor)) finalButton = 18;
//     else if ([20, 21, 22].includes(floor)) finalButton = 21;
//     else if ([23, 24, 25].includes(floor)) finalButton = 24;
//     else if ([26, 27, 28].includes(floor)) finalButton = 27;
//     else if ([29, 30, 31].includes(floor)) finalButton = 30;
//     else if ([32, 33, 34].includes(floor)) finalButton = 33;
//     else if ([35, 36, 37].includes(floor)) finalButton = 36;
//     else if ([38, 39, 40].includes(floor)) finalButton = 39;
//     else if ([41, 42, 43].includes(floor)) finalButton = 42;
//     else if ([44, 45, 46].includes(floor)) finalButton = 45;
//     else if ([47, 48, 49].includes(floor)) finalButton = 48;

//     setTimeout(() => {
//     buttonsImg.src = "images/buttons-off.jpg";
//     buttonsImg.style.opacity = 1;

//     if (finalButton) {
//       buttonsGlowImg.src = `images/button-${finalButton}.jpg`;

//       setTimeout(() => {
//         buttonsGlowImg.style.opacity = 1;
//       }, 1200); 
//     }
//   }, 1200);
// });
// };
