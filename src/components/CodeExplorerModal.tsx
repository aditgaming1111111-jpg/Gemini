import React, { useState } from 'react';
import { PHP_PROJECT_FILES, PHPFileItem } from '../phpProjectFiles';
import { FileCode, Download, Copy, Check, Folder, ChevronRight, X, ExternalLink } from 'lucide-react';
import JSZip from 'jszip';

interface CodeExplorerModalProps {
  isOpen: boolean;
  onClose: () => void;
}

export const CodeExplorerModal: React.FC<CodeExplorerModalProps> = ({ isOpen, onClose }) => {
  const [selectedFile, setSelectedFile] = useState<PHPFileItem>(PHP_PROJECT_FILES[0]);
  const [copied, setCopied] = useState(false);
  const [isZipping, setIsZipping] = useState(false);

  if (!isOpen) return null;

  const handleCopy = () => {
    navigator.clipboard.writeText(selectedFile.content);
    setCopied(true);
    setTimeout(() => setCopied(false), 2000);
  };

  const handleDownloadZip = async () => {
    setIsZipping(true);
    try {
      const zip = new JSZip();
      const rootFolder = zip.folder('store-management');

      PHP_PROJECT_FILES.forEach(file => {
        rootFolder?.file(file.path, file.content);
      });

      const content = await zip.generateAsync({ type: 'blob' });
      const url = window.URL.createObjectURL(content);
      const a = document.createElement('a');
      a.href = url;
      a.download = 'store-management-php-native.zip';
      document.body.appendChild(a);
      a.click();
      window.URL.revokeObjectURL(url);
      document.body.removeChild(a);
    } catch (err) {
      console.error('Failed to generate ZIP:', err);
    } finally {
      setIsZipping(false);
    }
  };

  const categories = Array.from(new Set(PHP_PROJECT_FILES.map(f => f.category)));

  return (
    <div className="fixed inset-0 bg-black/60 flex items-center justify-center p-4 z-50 animate-in fade-in duration-150">
      <div className="bg-white rounded-2xl border border-neutral-200 w-full max-w-5xl h-[85vh] shadow-2xl flex flex-col overflow-hidden">
        {/* Top Header */}
        <div className="p-4 border-b border-neutral-200 flex items-center justify-between bg-neutral-50/70">
          <div className="flex items-center gap-3">
            <div className="w-8 h-8 rounded-lg bg-neutral-900 text-white flex items-center justify-center font-bold">
              <FileCode className="w-4 h-4" />
            </div>
            <div>
              <h2 className="text-sm font-bold text-neutral-900">PHP Native Source Code Explorer & Downloader</h2>
              <p className="text-xs text-neutral-500">
                Struktur folder lengkap, standar PRD, siap copy-paste atau download langsung ke XAMPP/htdocs.
              </p>
            </div>
          </div>

          <div className="flex items-center gap-2">
            <button
              onClick={handleDownloadZip}
              disabled={isZipping}
              className="px-3.5 py-1.5 bg-neutral-900 hover:bg-black text-white rounded-lg text-xs font-semibold flex items-center gap-1.5 shadow-xs transition-colors"
            >
              <Download className="w-3.5 h-3.5" />
              <span>{isZipping ? 'Mempersiapkan ZIP...' : 'Download Full Project (.ZIP)'}</span>
            </button>
            <button
              onClick={onClose}
              className="p-1.5 text-neutral-400 hover:text-neutral-900 rounded-lg hover:bg-neutral-100"
            >
              <X className="w-4 h-4" />
            </button>
          </div>
        </div>

        {/* Content Layout */}
        <div className="flex-1 flex overflow-hidden">
          {/* Sidebar File Tree */}
          <div className="w-72 border-r border-neutral-200 overflow-y-auto p-3 space-y-4 bg-neutral-50/40 text-xs">
            {categories.map(cat => (
              <div key={cat}>
                <div className="flex items-center gap-1 text-[10px] font-bold uppercase tracking-wider text-neutral-400 mb-1.5 px-2">
                  <Folder className="w-3 h-3 text-neutral-400" />
                  <span>{cat}</span>
                </div>
                <div className="space-y-0.5">
                  {PHP_PROJECT_FILES.filter(f => f.category === cat).map(file => {
                    const isSelected = selectedFile.path === file.path;
                    return (
                      <button
                        key={file.path}
                        onClick={() => setSelectedFile(file)}
                        className={`w-full text-left px-2.5 py-1.5 rounded-lg flex items-center justify-between transition-colors ${
                          isSelected
                            ? 'bg-neutral-900 text-white font-semibold shadow-xs'
                            : 'text-neutral-700 hover:bg-neutral-200/60'
                        }`}
                      >
                        <span className="truncate font-mono text-[11px]">{file.path}</span>
                        {isSelected && <ChevronRight className="w-3 h-3 shrink-0" />}
                      </button>
                    );
                  })}
                </div>
              </div>
            ))}
          </div>

          {/* Main Code View Area */}
          <div className="flex-1 flex flex-col bg-neutral-950 text-neutral-100 overflow-hidden font-mono text-xs">
            <div className="px-4 py-2.5 bg-neutral-900 border-b border-neutral-800 flex items-center justify-between">
              <span className="font-bold text-neutral-300 font-mono">{selectedFile.path}</span>
              <button
                onClick={handleCopy}
                className="px-3 py-1 bg-neutral-800 hover:bg-neutral-700 text-neutral-200 rounded-md text-[11px] flex items-center gap-1.5 transition-colors"
              >
                {copied ? <Check className="w-3.5 h-3.5 text-emerald-400" /> : <Copy className="w-3.5 h-3.5" />}
                <span>{copied ? 'Tersalin!' : 'Copy Code'}</span>
              </button>
            </div>

            <div className="flex-1 p-4 overflow-auto">
              <pre className="text-[11px] leading-relaxed text-neutral-300 font-mono">
                <code>{selectedFile.content}</code>
              </pre>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
};
