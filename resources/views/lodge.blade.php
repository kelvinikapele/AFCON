
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Explore Lodges - TanzaniaStay</title>

<style>
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
  font-family: Arial, sans-serif;
}

body {
  background: #f4f6f9;
  color: #243447;
}

header {
  background: #073b4c;
  color: white;
  padding: 20px 6%;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo {
  font-size: 25px;
  font-weight: bold;
}

nav a {
  color: white;
  text-decoration: none;
  margin-left: 20px;
}

.page-title {
  padding: 35px 6%;
}

.page-title h1 {
  margin-bottom: 10px;
}

.main {
  display: grid;
  grid-template-columns: 260px 1fr;
  gap: 25px;
  padding: 0 6% 50px;
}

.filters, .lodge-card {
  background: white;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 3px 12px #0000000c;
}

.filters h3 {
  margin-bottom: 20px;
}

.filter-group {
  margin-bottom: 25px;
}

.filter-group label {
  display: block;
  margin-bottom: 10px;
  font-weight: bold;
}

.filter-group input,
.filter-group select {
  width: 100%;
  padding: 11px;
  border: 1px solid #ddd;
  border-radius: 7px;
}

.filter-group input[type=checkbox] {
  width: auto;
  margin-right: 8px;
}

.filter-group .option {
  font-weight: normal;
  margin: 10px 0;
}

.results-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  gap: 10px;
}

.results-header select {
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 7px;
}

.lodge-card {
  display: grid;
  grid-template-columns: 270px 1fr 150px;
  gap: 20px;
  margin-bottom: 20px;
}

.lodge-card img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  border-radius: 9px;
}

.lodge-info h2 {
  font-size: 21px;
  margin-bottom: 8px;
}

.location {
  color: #777;
  margin-bottom: 12px;
}

.stars {
  color: #f4a261;
  margin-bottom: 12px;
}

.quality {
  display: inline-block;
  background: #e5f3ef;
  color: #14765c;
  padding: 6px 10px;
  border-radius: 5px;
  font-size: 12px;
  font-weight: bold;
  margin-bottom: 12px;
}

.amenities {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 12px;
}

.amenities span {
  background: #f1f4f7;
  padding: 7px;
  border-radius: 5px;
  font-size: 12px;
}

.price-area {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  align-items: flex-end;
}

.price {
  font-size: 21px;
  font-weight: bold;
  color: #073b4c;
  text-align: right;
}

.price small {
  font-size: 12px;
  color: #777;
  font-weight: normal;
}

button {
  background: #073b4c;
  color: white;
  border: none;
  padding: 12px 16px;
  border-radius: 7px;
  cursor: pointer;
  font-weight: bold;
}

button:hover {
  background: #0b596d;
}

.no-results {
  display: none;
  padding: 30px;
  background: white;
  border-radius: 10px;
}

@media(max-width:950px) {
  .main {
    grid-template-columns: 1fr;
  }

  .lodge-card {
    grid-template-columns: 220px 1fr;
  }

  .price-area {
    grid-column: 1 / -1;
    flex-direction: row;
    align-items: center;
  }
}

@media(max-width:600px) {
  header {
    flex-direction: column;
    gap: 15px;
  }

  nav a {
    margin: 5px;
  }

  .lodge-card {
    grid-template-columns: 1fr;
  }

  .lodge-card img {
    height: 210px;
  }

  .price-area {
    grid-column: auto;
  }
}
</style>
</head>

<body>
@extends('admin.layout')
@session('content')
<header>
  <div class="logo">TanzaniaStay</div>
  <nav>
    <a href="{{ route('home') }}">Home</a>
    <a href="lodges.html">Explore</a>
    <a href="#">Login</a>
  </nav>
</header>

<div class="page-title">
  <h1>Explore Lodges & Hotels</h1>
  <p>Find the best accommodation across Tanzania.</p>
</div>

<div class="main">

<!-- FILTER SECTION -->
<aside class="filters">

<h3>Filter Results</h3>

<div class="filter-group">
<label>Location</label>
<select id="location">
<option value="">All Locations</option>
<option value="dar">Dar es Salaam</option>
<option value="arusha">Arusha</option>
<option value="zanzibar">Zanzibar</option>
<option value="dodoma">Dodoma</option>
</select>
</div>

<div class="filter-group">
<label>Maximum Price (TZS)</label>
<input type="number" id="maxPrice"
placeholder="e.g. 150000">
</div>

<div class="filter-group">
<label>Quality Category</label>

<label class="option">
<input type="checkbox" value="budget" class="quality-filter">
Budget
</label>

<label class="option">
<input type="checkbox" value="standard" class="quality-filter">
Standard
</label>

<label class="option">
<input type="checkbox" value="luxury" class="quality-filter">
Luxury
</label>
</div>

<div class="filter-group">
<label>Facilities</label>

<label class="option">
<input type="checkbox" value="wifi" class="facility-filter">
Wi-Fi
</label>

<label class="option">
<input type="checkbox" value="pool" class="facility-filter">
Swimming Pool
</label>

<label class="option">
<input type="checkbox" value="parking" class="facility-filter">
Parking
</label>

<label class="option">
<input type="checkbox" value="restaurant" class="facility-filter">
Restaurant
</label>

<label class="option">
<input type="checkbox" value="ac" class="facility-filter">
Air Conditioning
</label>
</div>

<button onclick="filterLodges()">Apply Filters</button>

</aside>

<!-- LODGE LIST -->
<section>

<div class="results-header">
<h3 id="resultCount">Available Lodges</h3>

<select id="sort" onchange="filterLodges()">
<option value="default">Recommended</option>
<option value="low">Lowest Price</option>
<option value="high">Highest Price</option>
<option value="rating">Highest Rating</option>
</select>
</div>

<div id="lodgeList">

<!-- LODGE 1 -->
<div class="lodge-card"
data-location="dar"
data-price="85000"
data-quality="standard"
data-rating="4.8"
data-facilities="wifi parking restaurant ac">

<img src="https://images.unsplash.com/photo-1566073771259-6a8506099945?w=700">

<div class="lodge-info">
<h2>Ocean View Lodge</h2>
<p class="location">📍 Dar es Salaam, Tanzania</p>

<div class="stars">★★★★★ 4.8 / 5</div>

<span class="quality">STANDARD QUALITY</span>

<p>Comfortable rooms with modern facilities and friendly services.</p>

<div class="amenities">
<span>📶 Wi-Fi</span>
<span>🚗 Parking</span>
<span>🍽 Restaurant</span>
<span>❄ AC</span>
</div>
</div>

<div class="price-area">
<p class="price">TZS 85,000 <small>/ night</small></p>
<button onclick="viewDetails('Ocean View Lodge')">
View Details
</button>
</div>

</div>

<!-- LODGE 2 -->
<div class="lodge-card"
data-location="arusha"
data-price="180000"
data-quality="luxury"
data-rating="4.9"
data-facilities="wifi pool parking restaurant ac">

<img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=700">

<div class="lodge-info">
<h2>Mountain View Resort</h2>
<p class="location">📍 Arusha, Tanzania</p>

<div class="stars">★★★★★ 4.9 / 5</div>

<span class="quality">LUXURY QUALITY</span>

<p>Premium accommodation with beautiful views and modern services.</p>

<div class="amenities">
<span>📶 Wi-Fi</span>
<span>🏊 Swimming Pool</span>
<span>🚗 Parking</span>
<span>🍽 Restaurant</span>
<span>❄ AC</span>
</div>
</div>

<div class="price-area">
<p class="price">TZS 180,000 <small>/ night</small></p>
<button onclick="viewDetails('Mountain View Resort')">
View Details
</button>
</div>

</div>

<!-- LODGE 3 -->
<div class="lodge-card"
data-location="zanzibar"
data-price="55000"
data-quality="budget"
data-rating="4.2"
data-facilities="wifi parking">

<img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=700">

<div class="lodge-info">
<h2>Paradise Guest House</h2>
<p class="location">📍 Zanzibar, Tanzania</p>

<div class="stars">★★★★☆ 4.2 / 5</div>

<span class="quality">BUDGET QUALITY</span>

<p>Affordable and comfortable accommodation for travellers.</p>

<div class="amenities">
<span>📶 Wi-Fi</span>
<span>🚗 Parking</span>
</div>
</div>

<div class="price-area">
<p class="price">TZS 55,000 <small>/ night</small></p>
<button onclick="viewDetails('Paradise Guest House')">
View Details
</button>
</div>

</div>

</div>

<div class="no-results" id="noResults">
<h3>No lodges found</h3>
<p>Try changing your filters.</p>
</div>

</section>
</div>
@endsession

<script>

function filterLodges() {

const location = document.getElementById("location").value;
const maxPrice = Number(document.getElementById("maxPrice").value) || Infinity;

const qualities = [...document.querySelectorAll(".quality-filter:checked")]
.map(x => x.value);

const facilities = [...document.querySelectorAll(".facility-filter:checked")]
.map(x => x.value);

const cards = [...document.querySelectorAll(".lodge-card")];

const sort = document.getElementById("sort").value;

let visibleCards = cards.filter(card => {

const matchLocation = !location ||
card.dataset.location === location;

const matchPrice = Number(card.dataset.price) <= maxPrice;

const matchQuality = qualities.length === 0 ||
qualities.includes(card.dataset.quality);

const lodgeFacilities = card.dataset.facilities.split(" ");

const matchFacilities = facilities.every(f =>
lodgeFacilities.includes(f)
);

return matchLocation && matchPrice &&
matchQuality && matchFacilities;

});

visibleCards.sort((a,b) => {

if(sort === "low")
return Number(a.dataset.price) - Number(b.dataset.price);

if(sort === "high")
return Number(b.dataset.price) - Number(a.dataset.price);

if(sort === "rating")
return Number(b.dataset.rating) - Number(a.dataset.rating);

return 0;
});

cards.forEach(card => card.style.display = "none");

visibleCards.forEach(card => {
card.style.display = "grid";
document.getElementById("lodgeList").appendChild(card);
});

document.getElementById("resultCount").innerText =
visibleCards.length + " Lodges Found";

document.getElementById("noResults").style.display =
visibleCards.length ? "none" : "block";

}

function viewDetails(name) {
alert("Umechagua " + name +
". Hapa utaelekezwa kwenye Lodge Details Page.");
}

</script>

</body>
</html>
