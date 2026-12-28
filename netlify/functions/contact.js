const nodemailer = require('nodemailer');

function escapeHtml(str) {
  return String(str || '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

exports.handler = async function (event) {
  if (event.httpMethod === 'OPTIONS') {
    return {
      statusCode: 204,
      headers: {
        'Access-Control-Allow-Origin': '*',
        'Access-Control-Allow-Headers': 'Content-Type',
        'Access-Control-Allow-Methods': 'POST, OPTIONS'
      },
      body: ''
    };
  }

  if (event.httpMethod !== 'POST') {
    return {
      statusCode: 405,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ status: 'error', message: 'Method not allowed' })
    };
  }

  try {
    let data = {};
    const contentType = (event.headers['content-type'] || event.headers['Content-Type'] || '').toLowerCase();
    if (contentType.includes('application/json')) {
      data = JSON.parse(event.body || '{}');
    } else {
      const params = new URLSearchParams(event.body || '');
      data = {
        userName: params.get('userName') || '',
        userEmail: params.get('userEmail') || '',
        userPhnumber: params.get('userPhnumber') || '',
        userMsg: params.get('userMsg') || ''
      };
    }

    const userName = (data.userName || '').trim();
    const userEmail = (data.userEmail || '').trim();
    const userPhnumber = (data.userPhnumber || '').trim();
    const userMsg = (data.userMsg || '').trim();

    if (!userName || !userEmail || !userPhnumber) {
      return {
        statusCode: 400,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ status: 'error', message: 'Please fill in all required fields.' })
      };
    }

    const transporter = nodemailer.createTransport({
      host: 'smtp.gmail.com',
      port: 587,
      secure: false,
      auth: {
        user: 'auromoonresidency@gmail.com',
        pass: 'bvro tgrw dttd vfra'
      },
      tls: {
        rejectUnauthorized: false
      }
    });

    const submittedAt = new Date().toLocaleString('en-IN', {
      timeZone: 'Asia/Kolkata',
      dateStyle: 'medium',
      timeStyle: 'short'
    });

    await transporter.sendMail({
      from: '"Auro Moon Residency" <auromoonresidency@gmail.com>',
      to: 'auromoonresidency@gmail.com',
      replyTo: userEmail || undefined,
      subject: `New Contact Enquiry from ${userName || 'Guest'}`,
      html: `
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden;">
          <div style="background-color: #084D28; color: #ffffff; padding: 20px 24px; border-bottom: 4px solid #E59F1E;">
            <h2 style="margin: 0; font-size: 20px;">New Contact Message — Auro Moon Residency</h2>
            <p style="margin: 4px 0 0; font-size: 13px; color: #d1fae5;">Submitted on ${escapeHtml(submittedAt)} IST</p>
          </div>
          <div style="padding: 24px; background-color: #ffffff;">
            <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
              <tr><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #6b7280; width: 35%;"><strong>Name</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #111827;">${escapeHtml(userName)}</td></tr>
              <tr><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #6b7280;"><strong>Email</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #111827;"><a href="mailto:${escapeHtml(userEmail)}">${escapeHtml(userEmail)}</a></td></tr>
              <tr><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #6b7280;"><strong>Phone Number</strong></td><td style="padding: 10px 0; border-bottom: 1px solid #f3f4f6; color: #111827;"><a href="tel:${escapeHtml(userPhnumber)}">${escapeHtml(userPhnumber)}</a></td></tr>
              <tr><td style="padding: 10px 0; color: #6b7280; vertical-align: top;"><strong>Message</strong></td><td style="padding: 10px 0; color: #111827; white-space: pre-line;">${userMsg ? escapeHtml(userMsg) : '<em>No message entered</em>'}</td></tr>
            </table>
          </div>
        </div>`,
      text: `New Contact Message\nName: ${userName}\nEmail: ${userEmail}\nPhone: ${userPhnumber}\nMessage: ${userMsg || 'No message entered'}`
    });

    return {
      statusCode: 200,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ status: 'success', name: userName })
    };
  } catch (err) {
    console.error('Netlify contact SMTP error:', err);
    return {
      statusCode: 500,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ status: 'error', message: 'Failed to send email. Please try again.' })
    };
  }
};
