<div style="font-family: Arial, sans-serif; background:#f1f5f9; padding:24px;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:16px; overflow:hidden; border:1px solid #e2e8f0;">

        <!-- Header -->
        <div style="padding:24px; background:#0f172a; color:white;">
            <h2 style="margin:0; font-size:20px;">
                🆕 New Ticket Created
            </h2>
            <p style="margin:6px 0 0; font-size:13px; color:#cbd5e1;">
                A new support request has been submitted
            </p>
        </div>

        <!-- Content -->
        <div style="padding:24px;">

            <!-- Title -->
            <h3 style="margin:0 0 16px; font-size:18px; color:#0f172a;">
                {{ $ticket->title }}
            </h3>

            <!-- Meta -->
            <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:20px;">

                <span style="background:#f1f5f9; padding:6px 10px; border-radius:999px; font-size:12px; color:#334155;">
                    📁 {{ $ticket->category }}
                </span>

                <span style="background:#fef3c7; padding:6px 10px; border-radius:999px; font-size:12px; color:#92400e;">
                    ⚡ {{ ucfirst($ticket->priority) }}
                </span>

            </div>

            <!-- Description Card -->
            <div style="background:#f8fafc; border:1px solid #e2e8f0; padding:16px; border-radius:12px;">
                <p style="margin:0 0 6px; font-size:12px; color:#64748b;">
                    Description
                </p>

                <p style="margin:0; font-size:14px; color:#0f172a; line-height:1.6;">
                    {{ $ticket->description }}
                </p>
            </div>

        </div>

        <!-- Footer -->
        <div style="padding:16px 24px; font-size:12px; color:#94a3b8; border-top:1px solid #e2e8f0;">
            AI Service Desk • Automated Notification
        </div>

    </div>
</div>