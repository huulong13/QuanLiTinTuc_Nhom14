"""Tổng hợp một đoạn tiếng Việt bằng mô hình Piper cục bộ."""
import sys
import wave
from pathlib import Path

ROOT = Path(__file__).resolve().parent
sys.path.insert(0, str(ROOT / "packages"))

from piper import PiperVoice

text = sys.stdin.buffer.read().decode("utf-8")
voice = PiperVoice.load(ROOT / "vi_VN-vais1000-medium.onnx")
with wave.open(sys.argv[1], "wb") as output:
    voice.synthesize_wav(text, output)

