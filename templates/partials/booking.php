<div class="col-lg-4 col-md-6 col-12">
   <div class="BookingFrom clearfix">
      <ul class="nav nav-tabs">
         <li class="nav-item">
           <a class="nav-link active" data-toggle="tab" href="#OneWay">One way</a>
         </li>
         <li class="nav-item">
           <a class="nav-link" data-toggle="tab" href="#ByHour">By the hour</a>
         </li>
      </ul>
      <!-- Tab panes -->
      <div class="tab-content">
      <div class="tab-pane active" id="OneWay">
         <div class="form-group">
             <label>From</label>
             <input type="text" class="form-control" placeholder="Address, airport, hotel,...">
             <span class="form-icon"><img src="<?= $GLOBALS['weburl']; ?>images/location.svg" alt="Pick-up - grandlanetransfer"/></span>
          </div>
          <div class="form-group">
             <label>To</label>
             <input type="text" class="form-control" placeholder="Address, airport, hotel,...">
             <span class="form-icon"><img src="<?= $GLOBALS['weburl']; ?>images/location.svg" alt="Drop off - grandlanetransfer"/></span>
          </div>
          <div class="form-group">
             <label>Date</label>
             <input type="text" class="form-control" placeholder="Sun, Aug 21, 2022">
             <span class="form-icon"><img src="<?= $GLOBALS['weburl']; ?>images/calendar.svg" alt="TIme and date picker - grandlanetransfer"/></span>
          </div>
          <div class="form-group">
             <label>Time</label>
             <input type="text" class="form-control" placeholder="12 PM : 25">
             <span class="form-icon"><img src="<?= $GLOBALS['weburl']; ?>images/time1.svg" alt="TIme and date picker - grandlanetransfer"/></span>
          </div>
          <button type="submit" class="btn-orange w-100">Search</button>
        </div>
      <div class="tab-pane fade" id="ByHour">
         <div class="form-group">
             <label>From</label>
             <input type="text" class="form-control" placeholder="Address, airport, hotel,...">
             <span class="form-icon"><img src="<?= $GLOBALS['weburl']; ?>images/location.svg" alt="Search - grandlanetransfer"/></span>
          </div>
          <div class="form-group">
             <label>Duration</label>
             <input type="text" class="form-control" placeholder="2 hours">
             <span class="form-icon"><img src="<?= $GLOBALS['weburl']; ?>images/time1.svg" alt="Time-- grandlanetransfer"/></span>
          </div>
          <div class="form-group">
             <label>Date</label>
             <input type="text" class="form-control" placeholder="Sun, Aug 21, 2022">
             <span class="form-icon"><img src="<?= $GLOBALS['weburl']; ?>images/calendar.svg" alt="Date - grandlanetransfer"/></span>
          </div>
          <div class="form-group">
             <label>Time</label>
             <input type="text" class="form-control" placeholder="12 PM : 25">
             <span class="form-icon"><img src="<?= $GLOBALS['weburl']; ?>images/time1.svg" alt="Time-- grandlanetransfer"/></span>
          </div>                      
          <button type="submit" class="btn-orange w-100">Search</button>
        </div>
      </div>
   </div>
</div> 
