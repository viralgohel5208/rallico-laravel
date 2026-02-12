<div class="commercial-table">
	<div class="single-table" data-aos="fade-up" data-aos-offset="100" data-aos-delay="200"
	data-aos-duration="1000" data-aos-easing="ease-in-out">
		<table class="table">
			<thead class="table-title">
				<tr>
					<th>
						<h3>Sizes</h3>
						<span>In Inches</span>
					</th>
					<th>
						<h3>Pro Members </h3>
						<span>Rates</span>
					</th>
				</tr>
			</thead>
			<tbody> 
	        @foreach($price as $val)   
				<tr>
					<td>{{$val->size}}</td>
					<td> <strike>{{$val->old_price}} ₹</strike>{{$val->new_price}} ₹</td>
				</tr>
			 @endforeach 
			</tbody>
		</table>
	</div>
</div>