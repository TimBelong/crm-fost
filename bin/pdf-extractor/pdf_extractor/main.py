from fastapi import FastAPI, File, UploadFile, HTTPException, Query, Depends, status
from fastapi.responses import JSONResponse
from fastapi.security import HTTPBasic, HTTPBasicCredentials
import pytesseract
from pdf2image import convert_from_path
import os
import tempfile
import json
import ollama
import re
from typing import List
import secrets

app = FastAPI(
    title="PDF Order Extractor API",
    description="An API to extract order information from PDF documents using OCR and AI.",
    version="1.0.0",
    root_path="/api"
)

security = HTTPBasic()

# Static credentials - in production, these should be in environment variables
AUTH_USERNAME = "admin"
AUTH_PASSWORD = "secret123"

def verify_credentials(credentials: HTTPBasicCredentials = Depends(security)):
    """
    Verify the basic auth credentials.
    """
    is_username_correct = secrets.compare_digest(credentials.username, AUTH_USERNAME)
    is_password_correct = secrets.compare_digest(credentials.password, AUTH_PASSWORD)
    
    if not (is_username_correct and is_password_correct):
        raise HTTPException(
            status_code=status.HTTP_401_UNAUTHORIZED,
            detail="Invalid credentials",
            headers={"WWW-Authenticate": "Basic"},
        )
    return credentials

@app.post(
    "/pdf/extract-order",
    summary="Extract Order Information",
    description="Upload a PDF file to extract order information using OCR and AI. The extracted information is returned in JSON format.",
    response_description="The extracted order information in JSON format.",
    dependencies=[Depends(verify_credentials)]
)
async def extract_order(
    file: UploadFile = File(..., description="The PDF file to be processed"),
    fields: List[str] = Query(default=["order_number"], description="List of fields to extract from the document")
):
    """
    Extracts order information from a PDF file.

    - **file**: The PDF file to be uploaded and processed.
    - **fields**: A list of fields to extract from the document.
    - **Returns**: A JSON object containing the extracted information.
    """
    # Save the uploaded PDF to a temporary file
    with tempfile.NamedTemporaryFile(delete=False, suffix=".pdf") as temp_pdf:
        temp_pdf.write(await file.read())
        temp_pdf_path = temp_pdf.name

    try:
        # Convert PDF pages to images
        images = convert_from_path(temp_pdf_path)

        # Run Tesseract OCR on each image and concatenate the results
        ocr_text = ""
        for image in images:
            ocr_text += pytesseract.image_to_string(image, lang='ces')

        # Use the original file name in the prompt
        original_file_name = file.filename

        # Prepare the JSON keys part of the prompt
        json_keys = ",\n".join([f'"{field}": "value of {field}"' for field in fields])

        # Prepare the prompt for Ollama
        prompt = f"""
        PDF file: {original_file_name}
        Extract the following information from the given order document and return it in JSON format:

        Here is the text of the order document:

        {ocr_text}

        Please format the extracted data as a JSON object with the following keys:
        {{
        "pdf_file_name": "file name of PDF file",
        {json_keys}
        }}
        """

        # Send the chat request to Ollama using ollama.chat
        response = ollama.chat(model="llama3.1", messages=[{"role": "user", "content": prompt}])

        # Check if the response contains an error
        if 'error' in response:
            raise HTTPException(status_code=500, detail="Error communicating with Ollama API")

        # Extract the JSON content from the response
        message_content = response.get('message', {}).get('content', '')
        
        # Use regex to extract JSON from the message content
        json_match = re.search(r'```(.*?)```', message_content, re.DOTALL)
        if not json_match:
            print(response)
            raise HTTPException(status_code=400, detail="Invalid JSON format returned")

        # Parse the extracted JSON
        extracted_data = json.loads(json_match.group(1).strip())

        # Validate JSON object syntax
        if not isinstance(extracted_data, dict) or not all(field in extracted_data for field in fields):
            raise HTTPException(status_code=400, detail="Invalid JSON format returned")

        return JSONResponse(content=extracted_data)

    finally:
        # Clean up the temporary file
        os.remove(temp_pdf_path)