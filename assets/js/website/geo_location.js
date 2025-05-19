// ============================== Geo Location ==============================

if (!"geolocation" in navigator) {
  alert("No geolocation available!");
}

var positionDenied = function () {
  console.log("Location Denied");
};

var revealPosition = function (position) {
  const lat = position.coords.latitude;
  const lng = position.coords.longitude;
  //Map_Quest_API(15K req per month free)
  // $.ajax({
  //   type: "get",
  //   url: "http://open.mapquestapi.com/geocoding/v1/reverse",
  //   data: {
  //     key: "JaMxhHx4xGTthT8UR1wj7Ln5T5AeR3Y9",
  //     location: position.coords.latitude + "," + position.coords.longitude,
  //   },
  //   success: function (data) {
  //     console.log(data.results[0].locations[0].adminArea3);
  //   },
  // });

  // Location IQ API (10K and 2 req per second free)
  $.ajax({
    type: "get",
    url: "https://us1.locationiq.com/v1/reverse.php",
    data: {
      key: "1f9e8bbcd218fb",
      lat: lat,
      lon: lng,
      format: "json",
    },
    success: function (response) {
      saveLocation(response, lat, lng);
    },
  });
};

function saveLocation(location, lat, lng) {
  $.ajax({
    type: "post",
    url: "https://schotest.com/api/location/post",
    data: {
      state: location.address.state,
      lat: lat,
      lng: lng,
    },
    dataType: "json",
    success: function (response) {
      if (response.status == "success") window.location.reload();
    },
  });
}

var geoSettings = {
  enableHighAccuracy: true,
  maximumAge: 30000,
  timeout: 20000,
};

function handlePermission() {
  navigator.permissions.query({ name: "geolocation" }).then(function (result) {
    if (result.state == "granted") {
      report(result.state);
      //   navigator.geolocation.getCurrentPosition(
      //     revealPosition,
      //     positionDenied,
      //     geoSettings
      //   );
    } else if (result.state == "prompt") {
      report(result.state);
      navigator.geolocation.getCurrentPosition(
        revealPosition,
        positionDenied,
        geoSettings
      );
    } else if (result.state == "denied") {
      report(result.state);
    }
    result.onchange = function () {
      report(result.state);
    };
  });
}

function revokePermission() {
  navigator.permissions.revoke({ name: "geolocation" }).then(function (result) {
    report(result.state);
  });
}

function report(state) {
  console.log("Permission: " + state);
}

handlePermission();
