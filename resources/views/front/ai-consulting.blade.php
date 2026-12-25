<section class="coe-wrap coe-section" id="coe-examples" aria-labelledby="coe-uses">
    <div class="coe-label">Use cases</div>
    <h2 id="coe-uses">Where AI can help your team</h2>
    <div class="coe-grid">
        @foreach ([
            ['comments-o', 'Customer support', 'Give agents a head start on routine enquiries.', 'An assistant checks your returns policy, drafts a reply and flags exceptions for a supervisor. Your agent reviews it before sending.'],
            ['file-text-o', 'Document processing', 'Turn incoming invoices into records your team can check.', 'AI reads a scanned invoice, matches the supplier and total to a purchase order, then highlights discrepancies for finance to review.'],
            ['line-chart', 'Demand forecasting', 'Spot stock shortages before the next order.', 'A forecasting model combines past sales with seasonal trends and current stock to suggest which products to reorder. Your buyer approves the quantities.'],
        ] as [$icon, $heading, $intro, $example])
            <article>
                <span class="coe-icon fa fa-{{ $icon }}" aria-hidden="true"></span>
                <h3>{{ $heading }}</h3>
                <p>{{ $intro }}</p>
                <details>
                    <summary>See an example</summary>
                    <p>{{ $example }}</p>
                </details>
            </article>
        @endforeach
    </div>
</section>

<section class="coe-process" aria-labelledby="coe-approach">
    <div class="coe-wrap coe-section coe-columns">
        <div>
            <div class="coe-label">Our approach</div>
            <h2 id="coe-approach">From first idea to daily use</h2>
            <p>Start with one task. Decide what a good result looks like before connecting AI to a live system.</p>
        </div>
        <ol>
            <li><h3>Choose a workflow</h3><p>We map the steps with your team and identify what to measure, such as time spent reviewing each invoice.</p></li>
            <li><h3>Test with real examples</h3><p>We compare the AI’s output with your team’s work and agree on which decisions need a human check.</p></li>
            <li><h3>Connect your tools</h3><p>We build a custom interface or API so your team can use models from OpenAI or Google Vertex AI inside your existing software.</p></li>
        </ol>
    </div>
</section>

<section class="coe-wrap coe-section coe-columns" aria-labelledby="coe-questions">
    <h2 id="coe-questions">Common questions</h2>
    <div>
        <details>
            <summary>What does RoyalTech offer?</summary>
            <div class="coe-copy">{!! html_entity_decode($service->content, ENT_QUOTES, 'UTF-8') !!}</div>
            @if (filled($service->content_one))
                <div class="coe-copy">{!! html_entity_decode($service->content_one, ENT_QUOTES, 'UTF-8') !!}</div>
            @endif
        </details>
        <details>
            <summary>Can we keep our current software?</summary>
            <p>Often, yes. We first check whether your software supports an API, a data export or another way to exchange information. That determines how the integration can work.</p>
        </details>
        <details>
            <summary>What should I bring to a consultation?</summary>
            <p>Bring a description of one repetitive task, the tools you use and an example with sensitive details removed. Tell us where delays or mistakes happen most often.</p>
        </details>
    </div>
</section>
