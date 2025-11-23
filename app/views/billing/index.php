<h1>Billing & Usage</h1>

<div class="billing-section">
    <h2>Current Subscription</h2>
    <?php if ($subscription): ?>
    <div class="subscription-card">
        <h3><?php echo htmlspecialchars($subscription['plan_name']); ?></h3>
        <p><strong>Status:</strong> <span class="badge badge-<?php echo $subscription['status']; ?>"><?php echo $subscription['status']; ?></span></p>
        <p><strong>Renewal Date:</strong> <?php echo $subscription['renewal_date'] ? date('M j, Y', strtotime($subscription['renewal_date'])) : 'N/A'; ?></p>

        <h4>Plan Limits</h4>
        <ul>
            <li>Max Assistants: <?php echo $subscription['max_assistants']; ?></li>
            <li>Max Users: <?php echo $subscription['max_users']; ?></li>
            <li>Requests per Month: <?php echo number_format($subscription['max_requests_per_month']); ?></li>
            <li>Tokens per Month: <?php echo number_format($subscription['max_estimated_tokens_per_month']); ?></li>
        </ul>
    </div>
    <?php else: ?>
    <p>No active subscription.</p>
    <?php endif; ?>
</div>

<div class="billing-section">
    <h2>Current Month Usage</h2>
    <?php if ($currentUsage): ?>
    <div class="usage-stats">
        <div class="usage-stat">
            <h4>Requests</h4>
            <p class="stat-number"><?php echo number_format($currentUsage['requests_count']); ?></p>
            <?php if ($subscription): ?>
            <small><?php echo number_format(($currentUsage['requests_count'] / $subscription['max_requests_per_month']) * 100, 1); ?>% of limit</small>
            <?php endif; ?>
        </div>
        <div class="usage-stat">
            <h4>Input Tokens</h4>
            <p class="stat-number"><?php echo number_format($currentUsage['estimated_tokens_input']); ?></p>
        </div>
        <div class="usage-stat">
            <h4>Output Tokens</h4>
            <p class="stat-number"><?php echo number_format($currentUsage['estimated_tokens_output']); ?></p>
        </div>
        <div class="usage-stat">
            <h4>Total Tokens</h4>
            <p class="stat-number"><?php echo number_format($currentUsage['estimated_tokens_input'] + $currentUsage['estimated_tokens_output']); ?></p>
            <?php if ($subscription): ?>
            <small><?php echo number_format((($currentUsage['estimated_tokens_input'] + $currentUsage['estimated_tokens_output']) / $subscription['max_estimated_tokens_per_month']) * 100, 1); ?>% of limit</small>
            <?php endif; ?>
        </div>
    </div>
    <?php else: ?>
    <p>No usage data for current month.</p>
    <?php endif; ?>
</div>

<div class="billing-section">
    <h2>Usage History</h2>
    <?php if (!empty($recentUsage)): ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>Month</th>
                <th>Requests</th>
                <th>Total Tokens</th>
                <th>API Calls</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recentUsage as $usage): ?>
            <tr>
                <td><?php echo $usage['month']; ?></td>
                <td><?php echo number_format($usage['requests_count']); ?></td>
                <td><?php echo number_format($usage['estimated_tokens_input'] + $usage['estimated_tokens_output']); ?></td>
                <td><?php echo number_format($usage['api_calls_count']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
