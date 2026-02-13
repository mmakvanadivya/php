
	<form action ="get.php" method="GET">
		<label> Name: </label> 
		<input type="text" name="name" required  placeholder="enter your name"> <br>
		<label> address: </label> 
		<input type="textarea" name="textarea" required  placeholder="enter your address"> <br>
		<label> number: </label> 
		<input type="number" name="number" required  placeholder="enter your number"> <br>
		<label> E-mail: </label> 
		<input type="E-mail" name="E-mail" required  placeholder="enter your e-mail"> <br>
		<label> password: </label> 
		<input type="password" name="password" required  placeholder="enter your password"> <br>
		<label> Gender: </label> Male 
		<input type="radio" name="gender" value="Male"> Female <input type="radio" name="gender" value="Female"> <br>
		<label> country: </label> <br>
		<select name="contry">
		<option value="India"> India </option>
		<option value="U.S"> U.S </option>
		<option value="U.K"> U.K  </option>
		<option value="Japan"> Japan </option>
		<option value="Chin">  Chin </option>
		</select> <br>

		<input type="submit" name="submit" value="submit"> <br>
	</form>
