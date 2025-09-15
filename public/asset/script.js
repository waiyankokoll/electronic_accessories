let prevScrollPos = window.pageYOffset;
const navbar = document.getElementById("navbar");

window.onscroll = function () {
  const currentScrollPos = window.pageYOffset;

  if (prevScrollPos > currentScrollPos) {
    // scrolling up → show
    navbar.style.top = "0";
  } else {
    // scrolling down → hide
    navbar.style.top = "-70px";
  }

  prevScrollPos = currentScrollPos;
};
const h5 = document.getElementById("myTitle");
console.log("H5 Height:", h5.offsetHeight + "px");
const elements = document.querySelectorAll(".truncate");
const maxLength = 130; // ပြချင်တဲ့ အက္ခရာ အရေအတွက်

elements.forEach(el => {
  if (el.innerText.length > maxLength) {
    el.innerText = el.innerText.substring(0, maxLength) + '...';
  }
});
const element = document.querySelectorAll(".product_name");
const maxLengths = 28; // ပြချင်တဲ့ အက္ခရာ အရေအတွက်

element.forEach(el => {
  if (el.innerText.length > maxLengths) {
    el.innerText = el.innerText.substring(0, maxLengths) + '...';
  }
});
// function fitText(el) {
//   let fontSize = parseInt(window.getComputedStyle(el).fontSize);

//   // စာသားအကျယ် > box အကျယ် ဖြစ်နေသလား စစ်
//   while (el.scrollWidth > el.clientWidth && fontSize > 8) {
//     fontSize--; // font size လျော့
//     el.style.fontSize = fontSize + "px";
//   }
// }

// // .name ထဲက h5 အားလုံးကို apply
// document.querySelectorAll(".name h5").forEach(el => {
//   fitText(el);
//   window.addEventListener("resize", () => fitText(el)); // Responsive
// });
// function Show(index) {
//     // Hide all tables
//     document.getElementById('item1').classList.add('d-none');
//     document.getElementById('item2').classList.add('d-none');
//     document.getElementById('item3').classList.add('d-none');

//     // Remove active from all page items
//     // document.querySelectorAll('.page-item').forEach(item => item.classList.remove('active'));

//     // Show selected table
//     document.getElementById('item' + index).classList.remove('d-none');

//     // Set active class on current pagination
//     document.querySelector('.grid_icon_container_child li:nth-child(' + index + ')');
//   }
//   // filter
//     const allCheckbox = document.getElementById("all");
//     const checkboxes = document.querySelectorAll(".category");
//     const items = document.querySelectorAll(".col");
//     const itemsContainer = document.querySelector(".items");

//     function filterItems() {
//       const selected = [...checkboxes].filter(x => x.checked).map(x => x.value);
//       items.forEach(item => {
//         const category = item.getAttribute("data-category");
//         if (selected.length === 0 || selected.includes(category)) {
//           item.classList.remove("hidden");
//         } else {
//           item.classList.add("hidden");
//         }
//       });
//     }

//     allCheckbox.addEventListener("change", () => {
//       if (allCheckbox.checked) {
//         checkboxes.forEach(cb => cb.checked = false);
//         items.forEach(item => item.classList.remove("hidden")); 
//       }
//     });

//     checkboxes.forEach(cb => {
//       cb.addEventListener("change", () => {
//         if ([...checkboxes].some(x => x.checked)) {
//           allCheckbox.checked = false;
//         } else {
//           allCheckbox.checked = true;
//         }
//         filterItems();
//       });
//     });

//     // View Switcher
//     document.getElementById("view2").addEventListener("click", () => {
//       itemsContainer.className = "row items row-cols-2";
//       setActive("view2");
//     });

//     document.getElementById("view3").addEventListener("click", () => {
//       itemsContainer.className = "row items row-cols-3";
//       setActive("view3");
//     });

//     document.getElementById("listView").addEventListener("click", () => {
//       itemsContainer.className = "row items list-view";
//       setActive("listView");
//     });

//     function setActive(id) {
//       document.querySelectorAll(".btn-group .btn").forEach(btn => btn.classList.remove("active"));
//       document.getElementById(id).classList.add("active");
//     }

// end filter

// add to cart
// $(document).ready(function () {
//   count()
//   $('.addtocart').click(function () {
//     //alert("dkjldkkd");
//     let id = $(this).data('id');
//     let name = $(this).data('name');
//     let price = $(this).data('price');
//     //console.log(id,name,price);
//     var item = {
//       id: id,
//       name: name,
//       price: price,
//       qty: 1,
//     }
//     console.log(item);
//     // let itemdata = JSON.stringify(item);
//     // localStorage.setItem('electronic', itemdata)

//     let itemstring = localStorage.getItem('electronic');
//     let itemarray;
//     if (itemstring == null) {
//       itemarray = [];

//     } else {
//       itemarray = JSON.parse(itemstring);
//     }
//     let status = false;
//     $.each(itemarray, function (i, v) {
//       if (id == v.id) {
//         v.qty++;
//         status = true;

//       }
//     })
//     if (status == false) {
//       itemarray.push(item);

//     }
//     let itemdata = JSON.stringify(itemarray);
//     //console.log(itemdata);
//     localStorage.setItem('electronic', itemdata);
//     count()
//   })
//   $('.addToCartTwo').click(function () {
//     alert("dkjldkkd");
//     let id = $(this).data('id');
//     let name = $(this).data('name');
//     let price = $(this).data('price');
//     let qty = $('#quantity').val();
//     //console.log(id,name,price);
//     var item = {
//       id: id,
//       name: name,
//       price: price,
//       qty: qty,
//     }
//     console.log(item);
//     // let itemdata = JSON.stringify(item);
//     // localStorage.setItem('electronic', itemdata)

//     let itemstring = localStorage.getItem('electronic');
//     let itemarray;
//     if (itemstring == null) {
//       itemarray = [];

//     } else {
//       itemarray = JSON.parse(itemstring);
//     }
//     let status = false;
//     $.each(itemarray, function (i, v) {
//       if (id == v.id) {
//         v.qty++;
//         status = true;

//       }
//     })
//     if (status == false) {
//       itemarray.push(item);

//     }
//     let itemdata = JSON.stringify(itemarray);
//     //console.log(itemdata);
//     localStorage.setItem('electronic', itemdata);
//     count()
//   })
//   function count(){
//         let itemstring = localStorage.getItem('electronic');
//         if(itemstring){
//             let itemArray = JSON.parse(itemstring);
//             //console.log(itemArray);
            
//             let count = 0;
//             $.each(itemArray, function(i,v){
//                 if(itemArray != 0){
//                     count += v.qty;
//                     $('#count').text(count);
//                 }else{
//                     $('#count').text('0')
//                 }
//             })
//         }
//     }
//   function getdata() {
//     let itemstring = localStorage.getItem('electronic');
//     if (itemstring) {
//       let itemarray = JSON.parse(itemstring);
//       let data = '';
//       let no = 1;
//       let total = 0;
//       $.each(itemarray, function (i, v) {
//         let name = v.name;
//         let price = v.price;
//         let qty = v.qty;

//       })
//     }


//   }

// })

// add to cart