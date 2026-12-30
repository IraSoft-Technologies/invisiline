const SITE_NAME = 'Invisiline Invisible Grills & Safety Nets';
const SITE_WHATSAPP_NUMBER = '918374718353';

const SECURITY_HEADERS = {
  'X-Content-Type-Options': 'nosniff',
  'X-Frame-Options': 'SAMEORIGIN',
  'Referrer-Policy': 'strict-origin-when-cross-origin',
  'Permissions-Policy': 'geolocation=(), microphone=(), camera=()',
};

function escapeHtml(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

function withSecurityHeaders(response, extraHeaders = {}) {
  const headers = new Headers(response.headers);
  for (const [key, val] of Object.entries(SECURITY_HEADERS)) {
    headers.set(key, val);
  }
  for (const [key, val] of Object.entries(extraHeaders)) {
    headers.set(key, val);
  }
  return new Response(response.body, {
    status: response.status,
    statusText: response.statusText,
    headers,
  });
}

function cleanText(formData, key, maxLen) {
  const raw = formData.get(key);
  if (typeof raw !== 'string') return '';
  return raw.trim().slice(0, maxLen);
}

function buildRefId() {
  const now = new Date();
  const ist = new Date(now.getTime() + 330 * 60 * 1000);
  const yy = String(ist.getUTCFullYear()).slice(-2);
  const mm = String(ist.getUTCMonth() + 1).padStart(2, '0');
  const dd = String(ist.getUTCDate()).padStart(2, '0');
  const bytes = new Uint8Array(2);
  crypto.getRandomValues(bytes);
  const randHex = Array.from(bytes, (b) => b.toString(16).padStart(2, '0')).join('').toUpperCase();
  return `IGSN-${yy}${mm}${dd}-${randHex}`;
}

function verifyOrigin(request, url) {
  const fetchSite = (request.headers.get('sec-fetch-site') || '').toLowerCase();
  if (fetchSite === 'cross-site') {
    return false;
  }
  const origin = request.headers.get('origin');
  if (!origin) {
    return true;
  }
  try {
    const originHost = new URL(origin).host.toLowerCase();
    const reqHost = url.host.toLowerCase();
    if (originHost === reqHost) return true;
    const allowedHosts = new Set(['invisiline.in', 'www.invisiline.in']);
    return allowedHosts.has(originHost) && allowedHosts.has(reqHost);
  } catch {
    return false;
  }
}

function buildSuccessBanner(refId, service, workMode, whatsappSummary) {
  const waUrl = `https://wa.me/${SITE_WHATSAPP_NUMBER}?text=${encodeURIComponent(whatsappSummary)}`;
  return (
    `<div class="alert alert-success" role="status" data-lead-success="1" data-lead-service="${escapeHtml(service)}" data-lead-mode="${escapeHtml(workMode)}">` +
    `<strong>Thank you! Your enquiry (Ref: ${escapeHtml(refId)}) has been recorded.</strong>` +
    `<p>Our Bengaluru team will review your requirements and confirm service availability, next steps and quotation details shortly. Want an even faster reply?</p>` +
    `<a class="btn btn-whatsapp btn-sm" href="${escapeHtml(waUrl)}" target="_blank" rel="noopener noreferrer">Send This Summary on WhatsApp</a>` +
    `</div>\n`
  );
}

function buildErrorBanner(errors) {
  const items = errors.map((err) => `<li>${escapeHtml(err)}</li>`).join('');
  return (
    `<div class="alert alert-error" role="alert">` +
    `<strong>Please check the following:</strong>` +
    `<ul>${items}</ul>` +
    `</div>\n`
  );
}

function restoreFieldValues(html, old) {
  const inputReplacements = [
    ['q_name', old.name],
    ['q_phone', old.phone],
    ['q_city', old.city],
    ['q_width', old.width_ft],
    ['q_height', old.height_ft],
    ['q_email', old.email],
  ];

  let out = html;
  for (const [id, val] of inputReplacements) {
    if (!val) continue;
    const re = new RegExp(`(<input\\b[^>]*\\bid="${id}"[^>]*\\bvalue=")([^"]*)(")`, 'i');
    out = out.replace(re, (_, p1, _prev, p3) => `${p1}${escapeHtml(val)}${p3}`);
  }
  if (old.details) {
    out = out.replace(
      /(<textarea\b[^>]*\bid="q_details"[^>]*>)([\s\S]*?)(<\/textarea>)/i,
      (_, p1, _prev, p3) => `${p1}${escapeHtml(old.details)}${p3}`
    );
  }
  if (old.service) {
    out = out.replace(
      new RegExp(`(<select\\b[^>]*\\bid="q_service"[\\s\\S]*?<option\\b[^>]*\\bvalue="${old.service.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')}"[^>]*)(>)`, 'i'),
      (_, p1, p2) => (/\bselected\b/i.test(p1) ? `${p1}${p2}` : `${p1} selected${p2}`)
    );
  }
  for (const [selId, selVal] of [['q_work_mode', old.work_mode], ['q_property', old.property_type]]) {
    if (!selVal) continue;
    const escaped = selVal.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    out = out.replace(
      new RegExp(`(<select\\b[^>]*\\bid="${selId}"[^>]*>)([\\s\\S]*?)(<\\/select>)`, 'i'),
      (_, open, body, close) => {
        const cleared = body.replace(/\s+selected(?=\s|>)/gi, '');
        const marked = cleared.replace(
          new RegExp(`(<option\\b[^>]*\\bvalue="${escaped}"[^>]*)(>)`, 'i'),
          '$1 selected$2'
        );
        return `${open}${marked}${close}`;
      }
    );
  }
  if (old.sub_service) {
    out = out.replace(
      /(<select\b[^>]*\bid="q_sub_service"[^>]*\bdata-initial=")([^"]*)(")/i,
      (_, p1, _prev, p3) => `${p1}${escapeHtml(old.sub_service)}${p3}`
    );
  }
  return out;
}

async function dispatchNotifications(env, lead, photoInfo) {
  if (env.LEADS_WEBHOOK_URL) {
    try {
      await fetch(env.LEADS_WEBHOOK_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ ...lead, photo_info: photoInfo }),
      });
    } catch (err) {
      console.error('LEADS_WEBHOOK_URL dispatch failed:', err);
    }
  }

  if (env.RESEND_API_KEY && env.LEADS_EMAIL_TO) {
    try {
      const toList = String(env.LEADS_EMAIL_TO)
        .split(',')
        .map((s) => s.trim())
        .filter(Boolean);
      if (toList.length > 0) {
        const textLines = [
          `Reference ID: ${lead.ref_id}`,
          `Name: ${lead.name}`,
          `Phone: ${lead.phone}`,
          `Email: ${lead.email || 'Not provided'}`,
          `Service: ${lead.service}${lead.sub_service ? ` (${lead.sub_service})` : ''}`,
          `Requirement: ${lead.work_mode}`,
          `Property Type: ${lead.property_type}`,
          `City / Area: ${lead.city || 'Not specified'}`,
          `Dimensions: ${lead.approx_sqft !== null ? `${lead.width_ft} ft x ${lead.height_ft} ft (~${lead.approx_sqft} sq.ft)` : 'Not specified'}`,
          `Notes: ${lead.details || 'None'}`,
          `Photo Attached: ${photoInfo || 'None'}`,
        ];
        await fetch('https://api.resend.com/emails', {
          method: 'POST',
          headers: {
            Authorization: `Bearer ${env.RESEND_API_KEY}`,
            'Content-Type': 'application/json',
          },
          body: JSON.stringify({
            from: env.RESEND_FROM || 'Invisiline Website <onboarding@resend.dev>',
            to: toList,
            reply_to: lead.email || undefined,
            subject: `[${SITE_NAME}] Enquiry ${lead.ref_id} - ${lead.service}`,
            text: textLines.join('\n'),
          }),
        });
      }
    } catch (err) {
      console.error('Resend dispatch failed:', err);
    }
  }
}

async function handleEnquiryPost(request, env, ctx, url) {
  const acceptsJson = (request.headers.get('accept') || '').includes('application/json') || url.pathname === '/api/enquiry';
  const errors = [];
  let photoInfo = '';
  let old = {
    name: '',
    phone: '',
    email: '',
    service: '',
    sub_service: '',
    work_mode: 'Material + Installation',
    property_type: 'Apartment',
    city: '',
    width_ft: '',
    height_ft: '',
    details: '',
  };

  if (!verifyOrigin(request, url)) {
    errors.push('Unable to verify request origin. Please refresh the page and submit again.');
  } else {
    let formData;
    try {
      formData = await request.formData();
    } catch {
      errors.push('Invalid form submission. Please try again or contact us via WhatsApp.');
    }

    if (formData) {
      if (cleanText(formData, 'company_website', 120) !== '') {
        errors.push('Unable to verify submission. Please try again or contact us via WhatsApp.');
      } else {
        old = {
          name: cleanText(formData, 'name', 120),
          phone: cleanText(formData, 'phone', 25),
          email: cleanText(formData, 'email', 160),
          service: cleanText(formData, 'service', 100),
          sub_service: cleanText(formData, 'sub_service', 120),
          work_mode: cleanText(formData, 'work_mode', 60) || 'Material + Installation',
          property_type: cleanText(formData, 'property_type', 60) || 'Apartment',
          city: cleanText(formData, 'city', 100),
          width_ft: cleanText(formData, 'width_ft', 20),
          height_ft: cleanText(formData, 'height_ft', 20),
          details: cleanText(formData, 'details', 1200),
        };

        if (old.name.length < 2) {
          errors.push('Please enter your full name.');
        }

        const digits = old.phone.replace(/\D/g, '');
        if (digits.length < 10 || digits.length > 13) {
          errors.push('Please enter a valid 10-digit phone / WhatsApp number.');
        }

        if (old.email !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(old.email)) {
          errors.push('Please enter a valid email address or leave it blank.');
        }

        if (old.service === '') {
          errors.push('Please select the service you need.');
        }

        const photoFile = formData.get('site_photo');
        if (photoFile && typeof photoFile === 'object' && 'size' in photoFile && photoFile.size > 0) {
          if (photoFile.size > 5 * 1024 * 1024) {
            errors.push('Uploaded photo must be smaller than 5 MB.');
          } else if (!['image/jpeg', 'image/png', 'image/webp'].includes(photoFile.type)) {
            errors.push('Only JPG, PNG, or WebP site photos are allowed.');
          } else {
            photoInfo = `${photoFile.name || 'site_photo'} (${Math.round(photoFile.size / 1024)} KB, ${photoFile.type})`;
          }
        }
      }
    }
  }

  let alertHtml = '';
  let responsePayload = null;

  if (errors.length === 0) {
    const width = Number.parseFloat(old.width_ft);
    const height = Number.parseFloat(old.height_ft);
    const approxSqft = Number.isFinite(width) && width > 0 && Number.isFinite(height) && height > 0
      ? Math.round(width * height * 10) / 10
      : null;

    const refId = buildRefId();
    const lead = {
      ref_id: refId,
      created_at: new Date().toISOString(),
      name: old.name,
      phone: old.phone,
      email: old.email,
      service: old.service,
      sub_service: old.sub_service,
      work_mode: old.work_mode,
      property_type: old.property_type,
      city: old.city,
      width_ft: old.width_ft,
      height_ft: old.height_ft,
      approx_sqft: approxSqft,
      details: old.details,
      photo_file: photoInfo || '',
      cf_country: request.cf?.country || 'unknown',
    };

    const whatsappSummary =
      `Hello ${SITE_NAME} (Ref: ${refId}),\n` +
      `Name: ${old.name}\n` +
      `Phone: ${old.phone}\n` +
      `Service: ${old.service}${old.sub_service ? ` - ${old.sub_service}` : ''}\n` +
      `Work Type: ${old.work_mode}\n` +
      `Property: ${old.property_type}\n` +
      `City: ${old.city || 'To be confirmed'}\n` +
      (approxSqft !== null ? `Approx Area: ${width}x${height} ft (${approxSqft} sq.ft)\n` : '') +
      (old.details ? `Details: ${old.details}` : '');

    console.log(JSON.stringify({ event: 'lead_enquiry', ...lead }));
    ctx.waitUntil(dispatchNotifications(env, lead, photoInfo || ''));

    alertHtml = buildSuccessBanner(refId, old.service, old.work_mode, whatsappSummary);
    responsePayload = {
      ok: true,
      ref_id: refId,
      whatsapp_url: `https://wa.me/${SITE_WHATSAPP_NUMBER}?text=${encodeURIComponent(whatsappSummary)}`,
    };
  } else {
    alertHtml = buildErrorBanner(errors);
    responsePayload = { ok: false, errors };
  }

  if (acceptsJson) {
    return new Response(JSON.stringify(responsePayload), {
      status: errors.length === 0 ? 200 : 400,
      headers: {
        ...SECURITY_HEADERS,
        'Content-Type': 'application/json; charset=UTF-8',
        'Cache-Control': 'no-store',
      },
    });
  }

  const assetReq = new Request(new URL('/contact-us', url.origin).toString(), { method: 'GET' });
  const assetRes = await env.ASSETS.fetch(assetReq);
  let html = await assetRes.text();

  if (errors.length > 0) {
    html = restoreFieldValues(html, old);
  }
  html = html.replace(/<form class="quote-form"/, () => `${alertHtml}<form class="quote-form"`);

  return new Response(html, {
    status: 200,
    headers: {
      ...SECURITY_HEADERS,
      'Content-Type': 'text/html; charset=UTF-8',
      'Cache-Control': 'no-store',
    },
  });
}

export default {
  async fetch(request, env, ctx) {
    const url = new URL(request.url);
    const method = request.method.toUpperCase();

    if ((url.pathname === '/contact-us' || url.pathname === '/api/enquiry') && method === 'POST') {
      return handleEnquiryPost(request, env, ctx, url);
    }

    if (url.pathname === '/api/enquiry') {
      return new Response(JSON.stringify({ error: 'Method Not Allowed' }), {
        status: 405,
        headers: {
          ...SECURITY_HEADERS,
          Allow: 'POST',
          'Content-Type': 'application/json; charset=UTF-8',
        },
      });
    }

    if (url.pathname === '/google1e83b5cc51e35c53.html' && (method === 'GET' || method === 'HEAD')) {
      const verifyReq = new Request(new URL('/google1e83b5cc51e35c53', url.origin).toString(), { method });
      const verifyRes = await env.ASSETS.fetch(verifyReq);
      if (verifyRes.status === 200) {
        return withSecurityHeaders(verifyRes, {
          'Content-Type': 'text/html; charset=UTF-8',
          'Cache-Control': 'public, max-age=300',
        });
      }
      return new Response(
        method === 'HEAD' ? null : 'google-site-verification: google1e83b5cc51e35c53.html',
        {
          status: 200,
          headers: {
            ...SECURITY_HEADERS,
            'Content-Type': 'text/html; charset=UTF-8',
            'Cache-Control': 'public, max-age=300',
          },
        }
      );
    }

    const assetRes = await env.ASSETS.fetch(request);
    return withSecurityHeaders(assetRes, {
      'Cache-Control': assetRes.headers.get('Cache-Control') || 'public, max-age=300',
    });
  },
};
