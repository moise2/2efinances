<div style="font-family: Arial, sans-serif; max-width: 600px; margin: auto; background: #ffffff; border-radius: 10px; box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1); padding: 20px;">
    <h3 style="color: #d32f2f; text-align: center; border-bottom: 2px solid #d32f2f; padding-bottom: 10px;">📩 Nouveau message de contact</h3>
    
    <p style="font-size: 16px; color: #333;"><strong>👤 Nom :</strong> {{ $messageData->name }}</p>
    <p style="font-size: 16px; color: #333;"><strong>✉️ Email :</strong> <a href="mailto:{{ $messageData->email }}" style="color: #d32f2f; text-decoration: none;">{{ $messageData->email }}</a></p>
    <p style="font-size: 16px; color: #333;"><strong>📌 Sujet :</strong> {{ $messageData->subject }}</p>
    <p style="font-size: 16px; color: #333;"><strong>📝 Message :</strong> <br> <span style="background: #f8f9fa; display: block; padding: 10px; border-left: 4px solid #d32f2f; border-radius: 5px;">{{ $messageData->message }}</span></p>

    <p style="text-align: center; margin-top: 20px;">
        <a href="mailto:{{ $messageData->email }}" style="background: #d32f2f; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">📩 Répondre</a>
    </p>
</div>
