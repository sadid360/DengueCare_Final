<?php
include "../../control/common/reports_control.php";
$title = "Area-wise dengue cases";
$section = "DengueCare";
include "../common/header.php";
?>
<p>These are reviewed classroom reports. They are sample data, not official surveillance figures.</p>
<form id="search" class="filters" method="get" onsubmit="loaddata();return false;" novalidate>
<label>District<input type="search" name="district" id="district" value="<?php echo htmlspecialchars($district); ?>" onkeyup="loaddata()"></label>
<label>Area<input type="search" name="area" id="area" value="<?php echo htmlspecialchars($area); ?>" onkeyup="loaddata()"></label>
<label>Report date<input type="text" placeholder="YYYY-MM-DD" name="date" id="date" value="<?php echo htmlspecialchars($date); ?>" onchange="loaddata()"></label>
<button>Search</button>
</form>
<p id="matches" role="status"><?php echo htmlspecialchars($result->num_rows); ?> results</p>
<div class="scroll"><table>
<thead><tr><th>Division</th><th>District</th><th>Area</th><th>Report date</th><th>Cases</th><th>Description</th></tr></thead>
<tbody id="results">
<?php while ($row=$result->fetch_assoc()) { ?>
<tr>
<td><?php echo htmlspecialchars($row["division"]); ?></td>
<td><?php echo htmlspecialchars($row["district"]); ?></td>
<td><?php echo htmlspecialchars($row["area"]); ?></td>
<td><?php echo htmlspecialchars($row["reportdate"]); ?></td>
<td><?php echo htmlspecialchars($row["cases"]); ?></td>
<td><?php echo htmlspecialchars($row["description"]); ?></td>

</tr>
<?php } ?>
</tbody></table></div>
<?php include "../common/footer.php"; ?>
