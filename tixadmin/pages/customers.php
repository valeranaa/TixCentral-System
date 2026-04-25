<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h1 class="form-title" style="margin: 0;">CUSTOMERS</h1>
    
    <div class="controls-row" style="display: flex; gap: 10px;">
        <select id="customerStatusFilter" class="select" style="width: 150px; margin-bottom: 0;">
            <option value="All">ALL STATUS</option>
            <option value="Active">ACTIVE</option>
            <option value="Inactive">INACTIVE</option>
        </select>
        
        <input type="text" id="customerSearch" class="input" placeholder="Search name or email..." style="width: 250px; margin-bottom: 0;">
    </div>
</div>

<div class="table-panel">
    <table>
        <thead>
            <tr>
                <th>FIRST NAME</th>
                <th>LAST NAME</th>
                <th>EMAIL</th>
                <th>STATUS</th>
            </tr>
        </thead>
        <tbody id="customerBody"></tbody>
    </table>
</div>